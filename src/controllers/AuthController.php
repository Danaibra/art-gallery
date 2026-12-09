<?php

class AuthController
{
    const MIN_PASSWORD_LENGTH = 8;

    private $users;
    private $favorites;
    private $mail;

    public function __construct(UserRepository $users, FavoriteRepository $favorites, $mail = [])
    {
        $this->users = $users;
        $this->favorites = $favorites;
        $this->mail = $mail;
    }

    public function register()
    {
        // Save email in lowercase so "User@mail.com" and "user@mail.com" count as the same user
        $name = input('name');
        $email = strtolower(input('email'));
        $password = input('password');
        $confirm = input('confirm_password');

        validateRequired([$name, $email, $password, $confirm]);
        validateEmail($email);
        validateSame($password, $confirm, '(!) Passwords do not match.');
        validateMinLength($password, self::MIN_PASSWORD_LENGTH, 'Password must be at least 8 characters.');

        if ($this->users->findByEmail($email) !== null) {
            throw new HttpException('This email is already registered.', 422);
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $user = $this->users->create($name, $email, $passwordHash);

        loginUser($user);
        return ['redirect' => 'index.php?page=profile'];
    }

    public function login()
    {
        $email = strtolower(input('email'));
        $password = input('password');

        validateRequired([$email, $password], 'Please enter your email and password.');

        // Show the same error for wrong email or wrong password so nobody can guess which emails exist
        $user = $this->users->findByEmail($email);
        if ($user === null || !password_verify($password, $user['password_hash'])) {
            throw new HttpException('(!) Wrong email or password. Please try again.', 422);
        }

        loginUser($user);

        if ($user['role'] === 'admin') {
            return ['redirect' => 'index.php?page=admin'];
        }
        return ['redirect' => 'index.php?page=profile'];
    }

    public function logout()
    {
        logoutUser();
        return ['redirect' => 'index.php'];
    }

    public function forgot()
    {
        $email = strtolower(input('email'));
        validateEmail($email);

        $user = $this->users->findByEmail($email);
        if ($user !== null) {
            // Save only a hashed copy of the reset token in the DB; the real token goes only in the user's email
            $token = bin2hex(random_bytes(32));
            $tokenHash = hash('sha256', $token);
            $expiresAt = date('Y-m-d H:i:s', time() + 3600);

            $this->users->saveResetToken((int) $user['id'], $tokenHash, $expiresAt);

            $resetUrl = $this->buildResetUrl($token);
            $subject = 'Reset your Art Gallery password';
            $body = "Hello " . $user['name'] . ",\n\n"
                . "We received a request to reset your password.\n"
                . "Open this link within 1 hour to choose a new password:\n\n"
                . $resetUrl . "\n\n"
                . "If you did not ask for this, you can safely ignore this email.";

            sendSmtpMail($user['email'], $subject, $body, $this->mail);
        }

        return ['message' => 'If this email is registered, a reset link has been sent. Please check your inbox.'];
    }

    public function reset()
    {
        $token = input('token');
        $password = input('password');
        $confirm = input('confirm_password');

        validateRequired([$token], 'Invalid or expired reset link.');
        validateRequired([$password, $confirm]);
        validateSame($password, $confirm, '(!) Passwords do not match.');
        validateMinLength($password, self::MIN_PASSWORD_LENGTH, 'Password must be at least 8 characters.');

        $tokenHash = hash('sha256', $token);
        $record = $this->users->findValidResetToken($tokenHash);
        if ($record === null) {
            throw new HttpException('This reset link is invalid or has expired.', 422);
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $this->users->updatePassword((int) $record['user_id'], $passwordHash);
        $this->users->markResetTokenUsed((int) $record['id']);

        return ['message' => 'Your password has been updated. You can log in now.'];
    }

    private function buildResetUrl($token)
    {
        if (!empty($this->mail['app_url'])) {
            return rtrim($this->mail['app_url'], '/') . '/index.php?page=login&token=' . urlencode($token);
        }

        // Check if the site is running over HTTPS (directly or behind a proxy)
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO'])) {
            $scheme = $_SERVER['HTTP_X_FORWARDED_PROTO'];
        }

        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $dir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        return $scheme . '://' . $host . $dir . '/index.php?page=login&token=' . urlencode($token);
    }

    public function me()
    {
        $user = currentUser();
        $username = strstr($user['email'], '@', true);

        return [
            'name' => $user['name'],
            'email' => $user['email'],
            'username' => $username,
            'role' => $user['role'],
            'saved_count' => $this->favorites->count($user['id']),
        ];
    }
}
