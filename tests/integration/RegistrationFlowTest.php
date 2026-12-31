<?php

declare(strict_types=1);

require_once __DIR__ . '/../httpdocs/api/auth.php';

class IntegrationRegistrationFlowTest extends PHPUnit\Framework\TestCase {
    private $pdo;
    
    protected function setUp(): void {
        require_once __DIR__ . '/../httpdocs/config/database.dev.php';
        $this->pdo = $pdo;
        
        $this->pdo->exec("DELETE FROM sessions WHERE user_id IN (SELECT id FROM users WHERE email LIKE '%test%')");
        $this->pdo->exec("DELETE FROM 2facodes WHERE email LIKE '%test%'");
        $this->pdo->exec("DELETE FROM users WHERE email LIKE '%test%'");
        $this->pdo->exec("DELETE FROM rate_limits");
    }
    
    public function testSuccessfulRegistration() {
        $email = 'testregister@example.com';
        
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        
        $input = json_encode([
            'act' => 'sendCode',
            'codeType' => 'register',
            'email' => $email
        ]);
        
        ob_start();
        try {
            include __DIR__ . '/../httpdocs/api/auth.php';
        } catch (Exception $e) {
        }
        $output = ob_get_clean();
        
        $result = json_decode($output, true);
        
        $this->assertTrue($result['success']);
        $this->assertEquals('Code wurde gesendet', $result['message']);
        
        $stmt = $this->pdo->prepare("SELECT code FROM 2facodes WHERE email = ? AND purpose = 'register'");
        $stmt->execute([$email]);
        $codeRecord = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $this->assertNotEmpty($codeRecord['code']);
        $code = $codeRecord['code'];
        
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        
        $input = json_encode([
            'act' => 'checkAndRegister',
            'email' => $email,
            'code' => $code,
            'first_name' => 'Test',
            'last_name' => 'User',
            'username' => 'su.testuser#123456',
            'password' => 'TestPassword123!'
        ]);
        
        ob_start();
        try {
            include __DIR__ . '/../httpdocs/api/auth.php';
        } catch (Exception $e) {
        }
        $output = ob_get_clean();
        
        $result = json_decode($output, true);
        
        $this->assertTrue($result['success']);
        $this->assertEquals('Registrierung abgeschlossen!', $result['message']);
        
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $this->assertNotEmpty($user['id']);
    }
    
    public function testRegistrationWithInvalidCode() {
        $email = 'testregisterinvalid@example.com';
        
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        
        $input = json_encode([
            'act' => 'checkAndRegister',
            'email' => $email,
            'code' => '000000',
            'first_name' => 'Test',
            'last_name' => 'User',
            'username' => 'su.testuser#123456',
            'password' => 'TestPassword123!'
        ]);
        
        ob_start();
        try {
            include __DIR__ . '/../httpdocs/api/auth.php';
        } catch (Exception $e) {
        }
        $output = ob_get_clean();
        
        $result = json_decode($output, true);
        
        $this->assertFalse($result['success']);
        $this->assertEquals('Falscher Code', $result['message']);
    }
    
    public function testRegistrationWithExpiredCode() {
        $email = 'testregisterexpired@example.com';
        
        $stmt = $this->pdo->prepare("INSERT INTO 2facodes (email, code, validuntil, purpose) VALUES (?, ?, ?, ?)");
        $stmt->execute([$email, '123456', date('Y-m-d H:i:s', time() - 600), 'register']);
        
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        
        $input = json_encode([
            'act' => 'checkAndRegister',
            'email' => $email,
            'code' => '123456',
            'first_name' => 'Test',
            'last_name' => 'User',
            'username' => 'su.testuser#123456',
            'password' => 'TestPassword123!'
        ]);
        
        ob_start();
        try {
            include __DIR__ . '/../httpdocs/api/auth.php';
        } catch (Exception $e) {
        }
        $output = ob_get_clean();
        
        $result = json_decode($output, true);
        
        $this->assertFalse($result['success']);
        $this->assertEquals('Abgelaufener Code', $result['message']);
    }
    
    public function testDuplicateEmailRegistration() {
        $password = 'TestPassword123!';
        $passwordHash = password_hash($password, PASSWORD_ARGON2ID);
        
        $email = 'testduplicate@example.com';
        
        $stmt = $this->pdo->prepare("INSERT INTO users (first_name, last_name, username, password_hash, role, email) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['Test', 'User', 'su.testuser#123456', $passwordHash, 'user', $email]);
        
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        
        $input = json_encode([
            'act' => 'sendCode',
            'codeType' => 'register',
            'email' => $email
        ]);
        
        ob_start();
        try {
            include __DIR__ . '/../httpdocs/api/auth.php';
        } catch (Exception $e) {
        }
        $output = ob_get_clean();
        
        $result = json_decode($output, true);
        
        $this->assertFalse($result['success']);
        $this->assertEquals('Email bereits von anderem Account verwendet', $result['message']);
    }
}
