<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/mail-templates.php';

const AUTH_COOKIE = 'schuhu-token';
const AUTH_LIFETIME = 21600;
const CODE_LIFETIME = 300;

function getPDO(): PDO {
    global $pdo;
    return $pdo;
}

function setAuthCookie(string $token, int $expires): void {
    $isSecure = (
        isset($_SERVER['HTTPS']) &&
        $_SERVER['HTTPS'] !== 'off'
    );

    setcookie('schuhu-token', $token, [
        'expires' => $expires,
        'path' => '/',
        'secure' => $isSecure,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

function clearAuthCookie(): void {
    $isSecure = (
        isset($_SERVER['HTTPS']) &&
        $_SERVER['HTTPS'] !== 'off'
    );

    setcookie('schuhu-token', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => $isSecure,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

function getAuthenticatedSession(): ?array {
    $token = $_COOKIE[AUTH_COOKIE] ?? '';

    if (!is_string($token) || $token === '') {
        return null;
    }

    $pdo = getPDO();

    $stmt = $pdo->prepare(
        'SELECT s.user_id, u.role
         FROM sessions s
         JOIN users u ON s.user_id = u.id
         WHERE s.token = ?
           AND s.expires_at > NOW()
    ');

    $stmt->execute([hash('sha256', $token)]);

    $session = $stmt->fetch(PDO::FETCH_ASSOC);

    return $session ?: null;
}

function getUserInfos(): ?array {
    $token = $_COOKIE[AUTH_COOKIE] ?? '';

    if (!is_string($token) || $token === '') {
        return null;
    }

    $pdo = getPDO();

    $stmt = $pdo->prepare(
        'SELECT u.first_name, u.last_name, u.username, u.email
         FROM sessions s
         JOIN users u ON s.user_id = u.id
         WHERE s.token = ?
           AND s.expires_at > NOW()
    ');

    $stmt->execute([hash('sha256', $token)]);

    $session = $stmt->fetch(PDO::FETCH_ASSOC);

    return $session ?: null;
}

function isAuthenticatet(): bool {
    return getAuthenticatedSession() !== null;
}

function requireAuth(): array {
    $session = getAuthenticatedSession();

    if ($session === null) {
        throw new Exception('Unauthorized');
    }

    return $session;
}

function requireRole(string $role): array {
    $session = requireAuth();

    if ($session['role'] !== $role) {
        throw new Exception('Forbidden');
    }

    return $session;
}

function requireRoles(array $roles): array {
    $session = requireAuth();

    if (!in_array($session['role'], $roles, true)) {
        throw new Exception('Forbidden');
    }

    return $session;
}

function authResponse(int $status, array $data): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode($data);
    exit;
}

function rateLimitExceeded(
    PDO $pdo,
    string $key,
    int $maxAttempts,
    int $windowSeconds
): bool {

    $now = date('Y-m-d H:i:s');

    $cutoff = date(
        'Y-m-d H:i:s',
        time() - $windowSeconds
    );

    $stmt = $pdo->prepare(
        'INSERT INTO rate_limits
            (rate_key, attempts, window_started_at)
         VALUES (?, 1, ?)
         ON DUPLICATE KEY UPDATE
            attempts = IF(
                window_started_at <= ?,
                1,
                attempts + 1
            ),
            window_started_at = IF(
                window_started_at <= ?,
                ?,
                window_started_at
            )'
    );

    $stmt->execute([
        $key,
        $now,
        $cutoff,
        $cutoff,
        $now
    ]);

    $stmt = $pdo->prepare(
        'SELECT attempts
         FROM rate_limits
         WHERE rate_key = ?'
    );

    $stmt->execute([$key]);

    $attempts = (int) $stmt->fetchColumn();

    return $attempts > $maxAttempts;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $input = json_decode(file_get_contents('php://input'), true);

    if (!is_array($input) || !isset($input['act'])) {
        authResponse(400, [
            'success' => false,
            'message' => 'Invalid request'
        ]);
    }

    try {

        if ($input['act'] === 'login') {

            if (
                !isset($input['email'], $input['password']) ||
                !is_string($input['email']) ||
                !is_string($input['password'])
            ) {
                authResponse(400, [
                    'success' => false,
                    'message' => 'Email and password are required'
                ]);
            }

            $email = trim($input['email']);
            $password = $input['password'];

            $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

            $emailLimited = rateLimitExceeded(
                $pdo,
                'login-email:' . hash('sha256', strtolower($email)),
                10,
                900
            );

            $ipLimited = rateLimitExceeded(
                $pdo,
                'login-ip:' . hash('sha256', $ip),
                30,
                900
            );

            if ($emailLimited || $ipLimited) {
                authResponse(429, [
                    'success' => false,
                    'message' => 'Zu viele Anfragen. Bitte später erneut versuchen.'
                ]);
            }

            $stmt = $pdo->prepare(
                'SELECT id, email, password_hash, role, first_name, last_name, username
                 FROM users
                 WHERE email = ?'
            );

            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user || !password_verify($password, $user['password_hash'])) {
                authResponse(401, [
                    'success' => false,
                    'message' => 'Invalid email or password'
                ]);
            }

            $token = bin2hex(random_bytes(32));
            $expiresAt = time() + AUTH_LIFETIME;

            $stmt = $pdo->prepare(
                'INSERT INTO sessions (user_id, token, expires_at)
                 VALUES (?, ?, ?)'
            );

            $stmt->execute([
                $user['id'],
                hash('sha256', $token),
                date('Y-m-d H:i:s', $expiresAt)
            ]);

            setAuthCookie($token, $expiresAt);

            unset($user['password_hash']);

            authResponse(200, [
                'success' => true,
                'message' => 'Login successful'
            ]);
        }

        if ($input['act'] === 'logout') {

            $token = $_COOKIE[AUTH_COOKIE] ?? '';

            if (is_string($token) && $token !== '') {
                $stmt = $pdo->prepare(
                    'DELETE FROM sessions WHERE token = ?'
                );
                $stmt->execute([hash('sha256', $token)]);
            }

            clearAuthCookie();

            authResponse(200, [
                'success' => true,
                'message' => 'Logout successful'
            ]);
        }

        if ($input['act'] === 'sendCode') {

            if (
                !isset($input['email']) ||
                !isset($input['codeType']) ||
                !is_string($input['email']) ||
                !is_string($input['codeType'])
            ) {
                authResponse(400, [
                    'success' => false,
                    'message' => 'Email and code type are required'
                ]);
            }

            $email = trim($input['email']);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                authResponse(400, [
                    'success' => false,
                    'message' => 'Invalid email address'
                ]);
            }
            $codeType = trim($input['codeType']);

            if ($codeType !== 'register' && $codeType !== 'resetPassword') {
                authResponse(400, [
                    'success' => false,
                    'message' => 'Invalid code type'
                ]);
            }

            if ($codeType === 'resetPassword') {

                $emailLimited = rateLimitExceeded(
                    $pdo,
                    'reset-send-email:' . hash('sha256', strtolower($email)),
                    3,
                    900
                );

                $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

                $ipLimited = rateLimitExceeded(
                    $pdo,
                    'reset-send-ip:' . hash('sha256', $ip),
                    10,
                    900
                );

                if ($emailLimited || $ipLimited) {
                    authResponse(429, [
                        'success' => false,
                        'message' => 'Zu viele Anfragen. Bitte später erneut versuchen.'
                    ]);
                }
            }

            if ($codeType === 'resetPassword') {
                $stmt = $pdo->prepare(
                    'SELECT email
                     FROM users
                     WHERE email = ?'
                );

                $stmt->execute([$email]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$user) {
                    authResponse(401, [
                        'success' => false,
                        'message' => 'Email nicht gefunden'
                    ]);
                }
            }

            $filePath = __DIR__ . '/disposable_email_blocklist.conf';
            if (file_exists($filePath)) {
                $blockedDomains = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            } else {
                authResponse(500, [
                    'success' => false,
                    'message' => "blocklist couldn't be loaded"
                ]);
            }

            $blockedDomains = array_filter(
                array_map('trim', array_map('strtolower', $blockedDomains)),
                fn($line) => $line !== '' && !str_starts_with($line, '#')
            );

            $domain = strtolower(substr(strrchr($email, "@"), 1));

            if (in_array($domain, $blockedDomains, true)) {
                authResponse(406, [
                    'success' => false,
                    'message' => "Bitte verwende keine Temporären email adressen."
                ]);
            }

            if ($codeType === 'register') {
                $stmt = $pdo->prepare(
                    'SELECT email
                     FROM users
                     WHERE email = ?'
                );

                $stmt->execute([$email]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($user) {
                    authResponse(401, [
                        'success' => false,
                        'message' => 'Email bereits von anderem Account verwendet'
                    ]);
                }
            }

            $code = random_int(100000, 999999);
            $expiresAt = time() + CODE_LIFETIME;

            $stmt = $pdo->prepare(
                'DELETE FROM 2facodes WHERE email = ? AND purpose = ?'
            );
            $stmt->execute([
                $email,
                $codeType
            ]);
            
            $stmt = $pdo->prepare(
                'INSERT INTO 2facodes (email, code, validuntil, purpose)
                 VALUES (?, ?, ?, ?)'
            );

            $stmt->execute([
                $email,
                $code,
                date('Y-m-d H:i:s', $expiresAt),
                $codeType
            ]);

            if ($codeType === 'register') {
                mailVerifyCode($code, $email);
            } elseif ($codeType === 'resetPassword') {
                mailResetPasswordCode($code, $email);
            }

            authResponse(200, [
                'success' => true,
                'message' => 'Code wurde gesendet'
            ]);
        }

        if ($input['act'] === 'checkAndRegister') {

            if (
                !isset($input['email'], $input['code'], $input['first_name'],$input['last_name'], $input['username'], $input['password']) ||
                !is_string($input['email']) ||
                !is_string($input['code']) ||
                !is_string($input['first_name']) ||
                !is_string($input['last_name']) ||
                !is_string($input['username']) ||
                !is_string($input['password'])
            ) {
                authResponse(400, [
                    'success' => false,
                    'message' => 'Email, username, first- and lastname, password and code are required'
                ]);
            }

            $email = trim($input['email']);
            $code = trim($input['code']);
            $first_name = ucfirst(strtolower(trim($input['first_name'])));
            $last_name = ucfirst(strtolower(trim($input['last_name'])));
            $username = trim($input['username']);
            $password_hash = password_hash(trim($input['password']), PASSWORD_ARGON2ID);

            $stmt = $pdo->prepare(
                'SELECT validuntil
                 FROM 2facodes
                 WHERE email = ? AND code = ? AND purpose = "register"'
            );

            $stmt->execute([$email, $code]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user) {
                authResponse(401, [
                    'success' => false,
                    'message' => 'Falscher Code'
                ]);
            }

            if (strtotime($user['validuntil']) < time()) {
                authResponse(401, [
                    'success' => false,
                    'message' => 'Abgelaufener Code'
                ]);
            }

            $stmt = $pdo->prepare(
                'DELETE FROM 2facodes WHERE email = ? AND purpose = "register"'
            );
            $stmt->execute([
                $email
            ]);
            
            $stmt = $pdo->prepare(
                'INSERT INTO users (first_name, last_name, username, password_hash, role, email)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );

            $stmt->execute([
                $first_name,
                $last_name,
                $username,
                $password_hash,
                'user',
                $email
            ]);

            authResponse(200, [
                'success' => true,
                'message' => 'Registrierung abgeschlossen!'
            ]);
        }

        if ($input['act'] === 'checkAndResetPassword') {

            if (
                !isset($input['email'], $input['code'], $input['password']) ||
                !is_string($input['email']) ||
                !is_string($input['code']) ||
                !is_string($input['password'])
            ) {
                authResponse(400, [
                    'success' => false,
                    'message' => 'Email, password and code are required'
                ]);
            }

            $email = trim($input['email']);
            $code = trim($input['code']);
            $password_hash = password_hash(trim($input['password']), PASSWORD_ARGON2ID);


            $emailLimited = rateLimitExceeded(
                $pdo,
                'reset-verify-email:' . hash('sha256', strtolower($email)),
                5,
                600
            );

            $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

            $ipLimited = rateLimitExceeded(
                $pdo,
                'reset-verify-ip:' . hash('sha256', $ip),
                20,
                600
            );

            if ($emailLimited || $ipLimited) {
                authResponse(429, [
                    'success' => false,
                    'message' => 'Zu viele Versuche. Bitte später erneut versuchen.'
                ]);
            }

            try {

                $pdo->beginTransaction();

                $stmt = $pdo->prepare(
                    'SELECT validuntil
                    FROM 2facodes
                    WHERE email = ?
                    AND code = ?
                    AND purpose = ?
                    FOR UPDATE'
                );

                $stmt->execute([
                    $email,
                    $code,
                    'resetPassword'
                ]);

                $resetCode = $stmt->fetch(PDO::FETCH_ASSOC);

                if (
                    !$resetCode ||
                    strtotime($resetCode['validuntil']) <= time()
                ) {
                    $pdo->rollBack();

                    authResponse(401, [
                        'success' => false,
                        'message' => 'Falscher oder abgelaufener Code'
                    ]);
                }

                $stmt = $pdo->prepare(
                    'SELECT id FROM users WHERE email = ? FOR UPDATE'
                );

                $stmt->execute([$email]);

                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$user) {
                    $pdo->rollBack();

                    authResponse(401, [
                        'success' => false,
                        'message' => 'Falscher oder abgelaufener Code'
                    ]);
                }

                $stmt = $pdo->prepare(
                    'UPDATE users
                    SET password_hash = ?
                    WHERE id = ?'
                );

                $stmt->execute([
                    $password_hash,
                    $user['id']
                ]);

                $stmt = $pdo->prepare(
                    'DELETE FROM 2facodes
                    WHERE email = ?
                    AND purpose = ?'
                );

                $stmt->execute([
                    $email,
                    'resetPassword'
                ]);

                $stmt = $pdo->prepare(
                    'DELETE FROM sessions WHERE user_id = ?'
                );

                $stmt->execute([
                    $user['id']
                ]);

                $pdo->commit();

            } catch (Throwable $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                throw $e;
            }

            authResponse(200, [
                'success' => true,
                'message' => 'Passwort erfolgreich zurückgesetzt!'
            ]);
        }

        authResponse(400, [
            'success' => false,
            'message' => 'Unknown action'
        ]);

    } catch (Throwable $e) {

        error_log('Auth error: ' . $e->getMessage());

        authResponse(500, [
            'success' => false,
            'message' => 'Internal server error'
        ]);
    }
}