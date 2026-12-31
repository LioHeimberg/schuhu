<?php

declare(strict_types=1);

require_once __DIR__ . '/../httpdocs/api/auth.php';

class IntegrationRateLimitingTest extends PHPUnit\Framework\TestCase {
    private $pdo;
    
    protected function setUp(): void {
        require_once __DIR__ . '/../httpdocs/config/database.dev.php';
        $this->pdo = $pdo;
        
        $this->pdo->exec("DELETE FROM sessions WHERE user_id IN (SELECT id FROM users WHERE email LIKE '%test%')");
        $this->pdo->exec("DELETE FROM 2facodes WHERE email LIKE '%test%'");
        $this->pdo->exec("DELETE FROM users WHERE email LIKE '%test%'");
        $this->pdo->exec("DELETE FROM rate_limits");
    }
    
    public function testLoginRateLimitEmail() {
        $password = 'TestPassword123!';
        $passwordHash = password_hash($password, PASSWORD_ARGON2ID);
        
        $email = 'ratelimit@example.com';
        
        $stmt = $this->pdo->prepare("INSERT INTO users (first_name, last_name, username, password_hash, role, email) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['Test', 'User', 'su.testuser#123456', $passwordHash, 'user', $email]);
        
        for ($i = 0; $i < 10; $i++) {
            $_SERVER['REQUEST_METHOD'] = 'POST';
            $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
            
            $input = json_encode(['act' => 'login', 'email' => $email, 'password' => 'WrongPassword']);
            
            ob_start();
            try {
                include __DIR__ . '/../httpdocs/api/auth.php';
            } catch (Exception $e) {
            }
            $output = ob_get_clean();
        }
        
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
        
        $this->assertEquals(429, http_response_code());
        $this->assertFalse($result['success']);
        $this->assertEquals('Zu viele Anfragen. Bitte später erneut versuchen.', $result['message']);
    }
    
    public function testLoginRateLimitIp() {
        $password = 'TestPassword123!';
        $passwordHash = password_hash($password, PASSWORD_ARGON2ID);
        
        for ($i = 0; $i < 30; $i++) {
            $email = "user{$i}@example.com";
            
            $stmt = $this->pdo->prepare("INSERT INTO users (first_name, last_name, username, password_hash, role, email) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute(['Test', 'User' . $i, 'su.testuser' . $i . '#123456', $passwordHash, 'user', $email]);
            
            $_SERVER['REQUEST_METHOD'] = 'POST';
            $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
            
            $input = json_encode(['act' => 'login', 'email' => $email, 'password' => 'WrongPassword']);
            
            ob_start();
            try {
                include __DIR__ . '/../httpdocs/api/auth.php';
            } catch (Exception $e) {
            }
            $output = ob_get_clean();
        }
        
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        
        $input = json_encode(['act' => 'login', 'email' => 'user31@example.com', 'password' => 'WrongPassword']);
        
        ob_start();
        try {
            include __DIR__ . '/../httpdocs/api/auth.php';
        } catch (Exception $e) {
        }
        $output = ob_get_clean();
        
        $result = json_decode($output, true);
        
        $this->assertEquals(429, http_response_code());
        $this->assertFalse($result['success']);
        $this->assertEquals('Zu viele Anfragen. Bitte später erneut versuchen.', $result['message']);
    }
    
    public function testResetPasswordRateLimitEmail() {
        $password = 'TestPassword123!';
        $passwordHash = password_hash($password, PASSWORD_ARGON2ID);
        
        $email = 'resetratelimit@example.com';
        
        $stmt = $this->pdo->prepare("INSERT INTO users (first_name, last_name, username, password_hash, role, email) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['Test', 'User', 'su.testuser#123456', $passwordHash, 'user', $email]);
        
        for ($i = 0; $i < 3; $i++) {
            $_SERVER['REQUEST_METHOD'] = 'POST';
            $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
            
            $input = json_encode([
                'act' => 'sendCode',
                'codeType' => 'resetPassword',
                'email' => $email
            ]);
            
            ob_start();
            try {
                include __DIR__ . '/../httpdocs/api/auth.php';
            } catch (Exception $e) {
            }
            $output = ob_get_clean();
        }
        
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        
        $input = json_encode([
            'act' => 'sendCode',
            'codeType' => 'resetPassword',
            'email' => $email
        ]);
        
        ob_start();
        try {
            include __DIR__ . '/../httpdocs/api/auth.php';
        } catch (Exception $e) {
        }
        $output = ob_get_clean();
        
        $result = json_decode($output, true);
        
        $this->assertEquals(429, http_response_code());
        $this->assertFalse($result['success']);
        $this->assertEquals('Zu viele Anfragen. Bitte später erneut versuchen.', $result['message']);
    }
    
    public function testResetPasswordVerifyRateLimit() {
        $password = 'TestPassword123!';
        $passwordHash = password_hash($password, PASSWORD_ARGON2ID);
        
        $email = 'resetverifyratelimit@example.com';
        
        $stmt = $this->pdo->prepare("INSERT INTO users (first_name, last_name, username, password_hash, role, email) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['Test', 'User', 'su.testuser#123456', $passwordHash, 'user', $email]);
        
        $stmt = $this->pdo->prepare("INSERT INTO 2facodes (email, code, validuntil, purpose) VALUES (?, ?, ?, ?)");
        $stmt->execute([$email, '123456', date('Y-m-d H:i:s', time() + 300), 'resetPassword']);
        
        for ($i = 0; $i < 5; $i++) {
            $_SERVER['REQUEST_METHOD'] = 'POST';
            $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
            
            $input = json_encode([
                'act' => 'checkAndResetPassword',
                'email' => $email,
                'code' => '000000',
                'password' => 'NewPassword456!'
            ]);
            
            ob_start();
            try {
                include __DIR__ . '/../httpdocs/api/auth.php';
            } catch (Exception $e) {
            }
            $output = ob_get_clean();
        }
        
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        
        $input = json_encode([
            'act' => 'checkAndResetPassword',
            'email' => $email,
            'code' => '000000',
            'password' => 'NewPassword456!'
        ]);
        
        ob_start();
        try {
            include __DIR__ . '/../httpdocs/api/auth.php';
        } catch (Exception $e) {
        }
        $output = ob_get_clean();
        
        $result = json_decode($output, true);
        
        $this->assertEquals(429, http_response_code());
        $this->assertFalse($result['success']);
        $this->assertEquals('Zu viele Versuche. Bitte später erneut versuchen.', $result['message']);
    }
}
