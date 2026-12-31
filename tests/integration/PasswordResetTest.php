<?php

declare(strict_types=1);

require_once __DIR__ . '/../httpdocs/api/auth.php';

class IntegrationPasswordResetTest extends PHPUnit\Framework\TestCase {
    private $pdo;
    
    protected function setUp(): void {
        require_once __DIR__ . '/../httpdocs/config/database.dev.php';
        $this->pdo = $pdo;
        
        $this->pdo->exec("DELETE FROM sessions WHERE user_id IN (SELECT id FROM users WHERE email LIKE '%test%')");
        $this->pdo->exec("DELETE FROM 2facodes WHERE email LIKE '%test%'");
        $this->pdo->exec("DELETE FROM users WHERE email LIKE '%test%'");
        $this->pdo->exec("DELETE FROM rate_limits");
    }
    
    public function testSuccessfulPasswordReset() {
        $password = 'OldPassword123!';
        $passwordHash = password_hash($password, PASSWORD_ARGON2ID);
        
        $email = 'testreset@example.com';
        
        $stmt = $this->pdo->prepare("INSERT INTO users (first_name, last_name, username, password_hash, role, email) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['Test', 'User', 'su.testuser#123456', $passwordHash, 'user', $email]);
        
        $userId = $this->pdo->lastInsertId();
        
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
        
        $this->assertTrue($result['success']);
        
        $stmt = $this->pdo->prepare("SELECT code FROM 2facodes WHERE email = ? AND purpose = 'resetPassword'");
        $stmt->execute([$email]);
        $codeRecord = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $this->assertNotEmpty($codeRecord['code']);
        $code = $codeRecord['code'];
        
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        
        $input = json_encode([
            'act' => 'checkAndResetPassword',
            'email' => $email,
            'code' => $code,
            'password' => 'NewPassword456!'
        ]);
        
        ob_start();
        try {
            include __DIR__ . '/../httpdocs/api/auth.php';
        } catch (Exception $e) {
        }
        $output = ob_get_clean();
        
        $result = json_decode($output, true);
        
        $this->assertTrue($result['success']);
        $this->assertEquals('Passwort erfolgreich zurückgesetzt!', $result['message']);
        
        $stmt = $this->pdo->prepare("SELECT password_hash FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $this->assertTrue(password_verify('NewPassword456!', $user['password_hash']));
    }
    
    public function testPasswordResetWithInvalidCode() {
        $password = 'OldPassword123!';
        $passwordHash = password_hash($password, PASSWORD_ARGON2ID);
        
        $email = 'testresetinvalid@example.com';
        
        $stmt = $this->pdo->prepare("INSERT INTO users (first_name, last_name, username, password_hash, role, email) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['Test', 'User', 'su.testuser#123456', $passwordHash, 'user', $email]);
        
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
        
        $this->assertFalse($result['success']);
        $this->assertEquals('Falscher oder abgelaufener Code', $result['message']);
    }
    
    public function testPasswordResetForNonExistentUser() {
        $email = 'testresetnonexistent@example.com';
        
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
        
        $this->assertFalse($result['success']);
        $this->assertEquals('Email nicht gefunden', $result['message']);
    }
}
