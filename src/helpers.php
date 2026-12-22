<?php

class HttpException extends Exception
{
}

function requestData()
{
    static $data = null;

    // JavaScript sends JSON, which PHP does not put in $_POST, so we read php://input once and reuse it
    if ($data === null) {
        $data = $_POST;

        $contentType = '';
        if (isset($_SERVER['CONTENT_TYPE'])) {
            $contentType = $_SERVER['CONTENT_TYPE'];
        }

        if (strpos($contentType, 'application/json') !== false) {
            $decoded = json_decode(file_get_contents('php://input'), true);
            if (is_array($decoded)) {
                $data = $decoded;
            } else {
                $data = [];
            }
        }
    }

    return $data;
}

function input($key)
{
    $body = requestData();
    $value = '';

    if (isset($body[$key])) {
        $value = $body[$key];
    } elseif (isset($_GET[$key])) {
        $value = $_GET[$key];
    }

    if (!is_scalar($value)) {
        return '';
    }
    return trim((string) $value);
}

function inputInt($key)
{
    return (int) input($key);
}

function uploadedFile($key)
{
    if (!isset($_FILES[$key]) || $_FILES[$key]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    return $_FILES[$key];
}

function sendJson($payload, $status = 200)
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function currentUser()
{
    if (isset($_SESSION['user'])) {
        return $_SESSION['user'];
    }
    return null;
}

function currentUserId()
{
    $user = currentUser();
    if ($user === null) {
        return 0;
    }
    return (int) $user['id'];
}

function loginUser($user)
{
    // Make a new session ID on login so an old stolen session ID cannot be reused
    session_regenerate_id(true);

    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role'],
    ];
}

function logoutUser()
{
    $_SESSION = [];
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    session_destroy();
}

function accessStatus($access)
{
    if ($access === 'public') {
        return 200;
    }

    $user = currentUser();
    if ($user === null) {
        return 401;
    }

    if ($access === 'admin' && $user['role'] !== 'admin') {
        return 403;
    }
    return 200;
}

function requireAccess($access)
{
    $status = accessStatus($access);

    if ($status === 401) {
        throw new HttpException('Please log in.', 401);
    }
    if ($status === 403) {
        throw new HttpException('Access denied.', 403);
    }
}

function csrfToken()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken()
{
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($token) || !hash_equals(csrfToken(), $token)) {
        throw new HttpException('Invalid security token. Please refresh the page.', 403);
    }
}

function clientIp()
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

function enforceRateLimit($key, $maxAttempts, $windowSeconds)
{
    $file = sys_get_temp_dir() . '/art_gallery_rl_' . hash('sha256', $key) . '.json';
    $handle = @fopen($file, 'c+');
    if (!$handle) {
        return;
    }

    if (!flock($handle, LOCK_EX)) {
        fclose($handle);
        return;
    }

    $now = time();
    $raw = stream_get_contents($handle);
    $timestamps = json_decode($raw ?: '[]', true);
    if (!is_array($timestamps)) {
        $timestamps = [];
    }

    $cutoff = $now - $windowSeconds;
    $recent = [];
    foreach ($timestamps as $ts) {
        if (is_int($ts) && $ts > $cutoff) {
            $recent[] = $ts;
        }
    }

    if (count($recent) >= $maxAttempts) {
        flock($handle, LOCK_UN);
        fclose($handle);
        throw new HttpException('Too many requests. Please wait a few minutes and try again.', 429);
    }

    $recent[] = $now;
    ftruncate($handle, 0);
    rewind($handle);
    fwrite($handle, json_encode($recent));
    fflush($handle);
    flock($handle, LOCK_UN);
    fclose($handle);
}

function validateRequired($values, $message = 'Please fill in all required fields.')
{
    foreach ($values as $value) {
        if ($value === '' || $value === null || $value === false || $value === 0) {
            throw new HttpException($message, 422);
        }
    }
}

function validateEmail($email)
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new HttpException('Please enter a valid email address.', 422);
    }
}

function validateMinLength($value, $length, $message)
{
    if (mb_strlen($value) < $length) {
        throw new HttpException($message, 422);
    }
}

function validateMaxLength($value, $length, $message)
{
    if (mb_strlen($value) > $length) {
        throw new HttpException($message, 422);
    }
}

function validateSame($first, $second, $message)
{
    if ($first !== $second) {
        throw new HttpException($message, 422);
    }
}

function validateYear($year)
{
    if ($year !== '' && !preg_match('/^\d{4}$/', $year)) {
        throw new HttpException('Please enter the year as YYYY.', 422);
    }
}

function validateYoutube($url)
{
    if ($url !== '' && youtubeId($url) === null) {
        throw new HttpException('Please enter a valid YouTube link.', 422);
    }
}

function validateOptionalUrl($url)
{
    if ($url !== '' && (!filter_var($url, FILTER_VALIDATE_URL) || !preg_match('~^https?://~i', $url))) {
        throw new HttpException('Please enter a valid http(s) URL.', 422);
    }
}

function saveImage($file, $settings)
{
    $tooBig = false;
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
        $tooBig = true;
    }
    if ($file['size'] > $settings['max_bytes']) {
        $tooBig = true;
    }
    if ($tooBig) {
        $megabytes = $settings['max_bytes'] / 1048576;
        throw new HttpException('Maximum size is ' . $megabytes . ' MB.', 422);
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new HttpException('Upload failed. Please try again.', 422);
    }

    // Check the real file content (not just the .jpg/.png name) to block fake/unsafe uploads
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!isset($settings['types'][$mime])) {
        throw new HttpException('Only JPG or PNG files are allowed.', 422);
    }

    // Random filename so uploaded files never overwrite each other
    $name = bin2hex(random_bytes(16)) . '.' . $settings['types'][$mime];

    $saved = move_uploaded_file($file['tmp_name'], $settings['dir'] . '/' . $name);
    if (!$saved) {
        throw new HttpException('The image could not be saved.', 500);
    }

    return $name;
}

function deleteImage($name, $settings)
{
    if ($name === null || $name === '') {
        return;
    }

    // basename() removes folder paths (like ../) so only files inside uploads/ can be deleted
    $path = $settings['dir'] . '/' . basename($name);
    if (is_file($path)) {
        unlink($path);
    }
}

function uploadUrl($name)
{
    if (!$name) {
        return null;
    }
    return 'uploads/' . $name;
}

function youtubeId($url)
{
    if ($url === null) {
        return null;
    }

    // Pulls the 11-character video ID out of any YouTube link format
    $pattern = '~^(?:https?://)?(?:www\.|m\.)?(?:youtube\.com/(?:watch\?(?:[^#]*&)?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~';
    if (preg_match($pattern, $url, $matches)) {
        return $matches[1];
    }
    return null;
}

function presentArtist($row)
{
    $works = 0;
    if (isset($row['works'])) {
        $works = (int) $row['works'];
    }

    return [
        'id' => (int) $row['id'],
        'name' => $row['name'],
        'years' => $row['years'],
        'biography' => $row['biography'],
        'youtube_url' => $row['youtube_url'],
        'youtube_id' => youtubeId($row['youtube_url']),
        'photo_url' => uploadUrl($row['photo']),
        'image_source_url' => $row['image_source_url'] ?? null,
        'text_source_url' => $row['text_source_url'] ?? null,
        'licence' => $row['licence'] ?? null,
        'works' => $works,
    ];
}

function presentArtwork($row)
{
    return [
        'id' => (int) $row['id'],
        'title' => $row['title'],
        'year' => $row['year'],
        'description' => $row['description'],
        'artist_id' => (int) $row['artist_id'],
        'artist_name' => $row['artist_name'],
        'image_url' => uploadUrl($row['image']),
        'image_source_url' => $row['image_source_url'] ?? null,
        'text_source_url' => $row['text_source_url'] ?? null,
        'licence' => $row['licence'] ?? null,
        'is_favorite' => (bool) $row['is_favorite'],
    ];
}

function presentList($rows, $presenter)
{
    $result = [];
    foreach ($rows as $row) {
        $result[] = call_user_func($presenter, $row);
    }
    return $result;
}

// Converts special HTML characters (<, >, &) into safe text so user input cannot run scripts
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
//created with ai assistance
function sendSmtpMail($to, $subject, $body, $mail)
{
    if (empty($mail['host']) || empty($mail['username']) || empty($mail['password']) || $mail['password'] === 'your-app-password') {
        throw new HttpException('Email service is not configured.', 503);
    }

    $host = $mail['host'];
    $port = (int) ($mail['port'] ?? 587);
    $encryption = strtolower((string) ($mail['encryption'] ?? 'tls'));
    $remote = ($encryption === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;

    $socket = @stream_socket_client($remote, $errno, $errstr, 15);
    if (!$socket) {
        throw new HttpException('Could not send the email. Please try again later.', 502);
    }

    stream_set_timeout($socket, 15);

    $read = function () use ($socket) {
        $reply = '';
        while (($line = fgets($socket, 515)) !== false) {
            $reply .= $line;
            if (strlen($line) < 4 || $line[3] === ' ') {
                break;
            }
        }
        return $reply;
    };

    $send = function ($command, $expectedCodes) use ($socket, $read) {
        if ($command !== null) {
            fwrite($socket, $command . "\r\n");
        }
        $reply = $read();
        $code = (int) substr($reply, 0, 3);
        if (!in_array($code, $expectedCodes, true)) {
            fclose($socket);
            throw new HttpException('Could not send the email. Please try again later.', 502);
        }
        return $reply;
    };

    $serverName = $_SERVER['SERVER_NAME'] ?? 'localhost';
    $send(null, [220]);
    $send('EHLO ' . $serverName, [250]);

    // Switch the connection to encrypted TLS before sending the email login
    if ($encryption === 'tls') {
        $send('STARTTLS', [220]);
        $crypto = @stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT);
        if (!$crypto) {
            fclose($socket);
            throw new HttpException('Could not send the email. Please try again later.', 502);
        }
        $send('EHLO ' . $serverName, [250]);
    }

    // SMTP expects the email username and password encoded in base64
    $send('AUTH LOGIN', [334]);
    $send(base64_encode($mail['username']), [334]);
    $send(base64_encode($mail['password']), [235]);

    $fromEmail = $mail['from_email'] ?: $mail['username'];
    $fromName = $mail['from_name'] ?? 'Art Gallery';
    $encodedFromName = '=?UTF-8?B?' . base64_encode($fromName) . '?=';
    $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';

    $send('MAIL FROM:<' . $fromEmail . '>', [250]);
    $send('RCPT TO:<' . $to . '>', [250, 251]);
    $send('DATA', [354]);

    $headers = [
        'Date: ' . date('r'),
        'From: ' . $encodedFromName . ' <' . $fromEmail . '>',
        'To: <' . $to . '>',
        'Subject: ' . $encodedSubject,
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
    ];

    // In SMTP, a line with a single "." means end of email, so add an extra dot if a line starts with "."
    $normalizedBody = str_replace(["\r\n", "\r"], "\n", $body);
    $normalizedBody = preg_replace('/^\./m', '..', $normalizedBody);
    $normalizedBody = str_replace("\n", "\r\n", $normalizedBody);

    $message = implode("\r\n", $headers) . "\r\n\r\n" . $normalizedBody . "\r\n.";
    $send($message, [250]);

    fwrite($socket, "QUIT\r\n");
    fclose($socket);
}
