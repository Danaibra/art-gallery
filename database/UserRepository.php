<?php

class UserRepository
{
    private $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function findByEmail($email)
    {
        $sql = "SELECT * FROM users WHERE email = ?";
        return $this->db->one($sql, [$email]);
    }

    public function create($name, $email, $passwordHash, $role = 'user')
    {
        $sql = "INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)";
        $id = $this->db->insert($sql, [$name, $email, $passwordHash, $role]);

        return [
            'id' => $id,
            'name' => $name,
            'email' => $email,
            'role' => $role,
        ];
    }

    public function updatePassword($userId, $passwordHash)
    {
        $sql = "UPDATE users SET password_hash = ? WHERE id = ?";
        $this->db->execute($sql, [$passwordHash, $userId]);
    }

    public function saveResetToken($userId, $tokenHash, $expiresAt)
    {
        $this->db->execute("DELETE FROM password_resets WHERE user_id = ? OR expires_at < NOW()", [$userId]);
        $sql = "INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (?, ?, ?)";
        $this->db->insert($sql, [$userId, $tokenHash, $expiresAt]);
    }

    public function findValidResetToken($tokenHash)
    {
        $sql = "SELECT * FROM password_resets WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW()";
        return $this->db->one($sql, [$tokenHash]);
    }

    public function markResetTokenUsed($id)
    {
        $sql = "UPDATE password_resets SET used_at = NOW() WHERE id = ?";
        $this->db->execute($sql, [$id]);
    }
}
