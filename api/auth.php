<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

const AUTH_COOKIE = 'schuhu-token';
const AUTH_LIFETIME = 21600;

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

    $stmt->execute([$token]);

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

    $stmt->execute([$token]);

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
                $token,
                date('Y-m-d H:i:s', $expiresAt)
            ]);

            setAuthCookie($token, $expiresAt);

            unset($user['password_hash']);

            authResponse(200, [
                'success' => true,
                'message' => 'Login successful',
                'user' => $user,
                'expires_at' => date('Y-m-d H:i:s', $expiresAt)
            ]);
        }

        if ($input['act'] === 'logout') {

            $token = $_COOKIE[AUTH_COOKIE] ?? '';

            if (is_string($token) && $token !== '') {
                $stmt = $pdo->prepare(
                    'DELETE FROM sessions WHERE token = ?'
                );
                $stmt->execute([$token]);
            }

            clearAuthCookie();

            authResponse(200, [
                'success' => true,
                'message' => 'Logout successful'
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