<?php

declare(strict_types=1);

require_once __DIR__ . '/../httpdocs/api/auth.php';

class IntegrationAuthFlowTest extends PHPUnit\Framework\TestCase {
    private $pdo;
    
    protected function setUp(): void {
        require_once __DIR__ . '/../httpdocs/config/database.dev.php';
        $this->pdo = $pdo;
        
        $this->pdo->exec("DELETE FROM sessions WHERE user_id IN (SELECT id FROM users WHERE email LIKE '%test%')");
        $this->pdo->exec("DELETE FROM 2facodes WHERE email LIKE '%test%'");
        $this->pdo->exec("DELETE FROM users WHERE email LIKE '%test%'");
        $this->pdo->exec("DELETE FROM rate_limits");
    }
    
    public function testSuccessfulLogin() {
        $password = 'TestPassword123!';
        $passwordHash = password_hash($password, PASSWORD_ARGON2ID);
        
        $email = 'testlogin@example.com';
        
        $stmt = $this->pdo->prepare("INSERT INTO users (first_name, last_name, username, password_hash, role, email) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['Test', 'User', 'su.testuser#123456', $passwordHash, 'user', $email]);
        
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        
        $input = json_encode(['act' => 'login', 'email' => $email, 'password' => $password]);
        
        ob_start();
        try {
            include __DIR__ . '/../httpdocs/api/auth.php';
        } catch (Exception $e) {
        }
        $output = ob_get_clean();
        
        $result = json_decode($output, true);
        
        $this->assertTrue($result['success']);
        $this->assertEquals('Login successful', $result['message']);
        
        $stmt = $this->pdo->prepare("SELECT token FROM sessions WHERE user_id = (SELECT id FROM users WHERE email = ?)");
        $stmt->execute([$email]);
        $session = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $this->assertNotEmpty($session['token']);
    }
    
    public function testFailedLoginWithInvalidPassword() {
        $password = 'TestPassword123!';
        $passwordHash = password_hash($password, PASSWORD_ARGON2ID);
        
        $email = 'testloginfail@example.com';
        
        $stmt = $this->pdo->prepare("INSERT INTO users (first_name, last_name, username, password_hash, role, email) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['Test', 'User', 'su.testuser#123456', $passwordHash, 'user', $email]);
        
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        
        $input = json_encode(['act' => 'login', 'email' => $email, 'password' => 'WrongPassword']);
        
        ob_start();
        try {
            include __DIR__ . '/../httpdocs/api/auth.php';
        } catch (Exception $e) {
        }
        $output = ob_get_clean();
        
        $result = json_decode($output, true);
        
        $this->assertFalse($result['success']);
        $this->assertEquals('Invalid email or password', $result['message']);
    }
    
    public function testLogout() {
        $password = 'TestPassword123!';
        $passwordHash = password_hash($password, PASSWORD_ARGON2ID);
        
        $email = 'testlogout@example.com';
        
        $stmt = $this->pdo->prepare("INSERT INTO users (first_name, last_name, username, password_hash, role, email) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['Test', 'User', 'su.testuser#123456', $passwordHash, 'user', $email]);
        
        $userId = $this->pdo->lastInsertId();
        
        $token = bin2hex(random_bytes(32));
        $expiresAt = time() + 21600;
        
        $stmt = $this->pdo->prepare("INSERT INTO sessions (user_id, token, expires_at) VALUES (?, ?, ?)");
        $stmt->execute([$userId, hash('sha256', $token), date('Y-m-d H:i:s', $expiresAt)]);
        
        $_COOKIE['schuhu-token'] = $token;
        
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        
        $input = json_encode(['act' => 'logout']);
        
        ob_start();
        try {
            include __DIR__ . '/../httpdocs/api/auth.php';
        } catch (Exception $e) {
        }
        $output = ob_get_clean();
        
        $result = json_decode($output, true);
        
        $this->assertTrue($result['success']);
        $this->assertEquals('Logout successful', $result['message']);
        
        $stmt = $this->pdo->prepare("SELECT id FROM sessions WHERE token = ?");
        $stmt->execute([hash('sha256', $token)]);
        $session = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $this->assertEmpty($session);
    }
}
