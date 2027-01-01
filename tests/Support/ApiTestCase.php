<?php

declare(strict_types=1);

abstract class ApiTestCase extends PHPUnit\Framework\TestCase
{
    protected PDO $pdo;
    protected string $baseUrl;

    protected function setUp(): void
    {
        parent::setUp();

        $databaseName = getenv('DB_NAME') ?: 'schuhu_test';

        if ($databaseName !== 'schuhu_test') {
            throw new RuntimeException('Tests dürfen nur auf schuhu_test ausgeführt werden.');
        }

        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $user = getenv('DB_USER') ?: 'dev';
        $password = getenv('DB_PASS') ?: 'dev#123';

        $this->pdo = new PDO(
            "mysql:host={$host};dbname={$databaseName};charset=utf8mb4",
            $user,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );

        $this->baseUrl = rtrim(
            getenv('TEST_BASE_URL') ?: 'http://127.0.0.1:8080',
            '/'
        );

        $this->pdo->exec(
            "DELETE FROM sessions WHERE user_id IN (
                SELECT id FROM users
                WHERE email LIKE 'phpunit_%@example.com'
            )"
        );

        $this->pdo->exec(
            "DELETE FROM `2facodes`
             WHERE email LIKE 'phpunit_%@example.com'"
        );

        $this->pdo->exec(
            "DELETE FROM users
             WHERE email LIKE 'phpunit_%@example.com'"
        );

        $this->pdo->exec('DELETE FROM rate_limits');

        $_COOKIE = [];
    }

    protected function uniqueEmail(): string
    {
        return 'phpunit_' . bin2hex(random_bytes(8)) . '@example.com';
    }

    protected function uniqueUsername(): string
    {
        return 'phpunit_' . bin2hex(random_bytes(8));
    }

    protected function createUser(
        ?string $email = null,
        string $password = 'TestPassword123!',
        string $role = 'user'
    ): int {
        $email ??= $this->uniqueEmail();

        $stmt = $this->pdo->prepare(
            'INSERT INTO users
                (first_name, last_name, username, password_hash, role, email)
             VALUES (?, ?, ?, ?, ?, ?)'
        );

        $stmt->execute([
            'Test',
            'User',
            $this->uniqueUsername(),
            password_hash($password, PASSWORD_ARGON2ID),
            $role,
            $email
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    protected function createSession(
        int $userId,
        ?int $expiresAt = null
    ): string {
        $token = bin2hex(random_bytes(32));
        $expiresAt ??= time() + 21600;

        $stmt = $this->pdo->prepare(
            'INSERT INTO sessions (user_id, token, expires_at)
             VALUES (?, ?, ?)'
        );

        $stmt->execute([
            $userId,
            hash('sha256', $token),
            date('Y-m-d H:i:s', $expiresAt)
        ]);

        return $token;
    }

    protected function getCode(string $email, string $purpose): string
    {
        $stmt = $this->pdo->prepare(
            'SELECT code FROM `2facodes`
             WHERE email = ? AND purpose = ?'
        );

        $stmt->execute([$email, $purpose]);

        $code = $stmt->fetchColumn();

        self::assertNotFalse($code, 'Test code was not found.');

        return (string) $code;
    }

    protected function postAuth(
        array $payload,
        ?string $token = null
    ): array {
        $handle = curl_init($this->baseUrl . '/api/auth');

        $headers = [];

        curl_setopt_array($handle, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode(
                $payload,
                JSON_THROW_ON_ERROR
            ),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json'
            ],
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_HEADERFUNCTION => static function (
                $handle,
                string $line
            ) use (&$headers): int {
                $headers[] = trim($line);
                return strlen($line);
            }
        ]);

        if ($token !== null) {
            curl_setopt(
                $handle,
                CURLOPT_COOKIE,
                'schuhu-token=' . $token
            );
        }

        $body = curl_exec($handle);
        $error = curl_error($handle);
        $status = (int) curl_getinfo(
            $handle,
            CURLINFO_HTTP_CODE
        );

        curl_close($handle);

        if ($body === false) {
            throw new RuntimeException(
                'API request failed: ' . $error
            );
        }

        $data = json_decode(
            $body,
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        if (!is_array($data)) {
            throw new RuntimeException('Invalid API response.');
        }

        return [
            'status' => $status,
            'body' => $data,
            'headers' => $headers
        ];
    }
}