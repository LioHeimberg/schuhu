<?php

declare(strict_types=1);

require_once __DIR__ . '/../httpdocs/api/auth.php';

class ValidationTest extends PHPUnit\Framework\TestCase {
    private $pdo;
    
    protected function setUp(): void {
        require_once __DIR__ . '/../httpdocs/config/database.dev.php';
        $this->pdo = $pdo;
        
        $this->pdo->exec("DELETE FROM users WHERE email LIKE '%test%'");
        $this->pdo->exec("DELETE FROM rate_limits");
    }
    
    public function testEmailValidationEmptyEmail() {
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        $_FILES = [];
        
        $input = json_encode(['act' => 'login', 'email' => '', 'password' => 'test123']);
        
        ob_start();
        try {
            include __DIR__ . '/../httpdocs/api/auth.php';
        } catch (Exception $e) {
        }
        $output = ob_get_clean();
        
        $result = json_decode($output, true);
        $this->assertFalse($result['success']);
    }
    
    public function testEmailValidationMissingPassword() {
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        
        $input = json_encode(['act' => 'login', 'email' => 'test@example.com']);
        
        ob_start();
        try {
            include __DIR__ . '/../httpdocs/api/auth.php';
        } catch (Exception $e) {
        }
        $output = ob_get_clean();
        
        $result = json_decode($output, true);
        $this->assertFalse($result['success']);
    }
    
    public function testSendCodeValidationMissingEmail() {
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        
        $input = json_encode(['act' => 'sendCode', 'codeType' => 'register']);
        
        ob_start();
        try {
            include __DIR__ . '/../httpdocs/api/auth.php';
        } catch (Exception $e) {
        }
        $output = ob_get_clean();
        
        $result = json_decode($output, true);
        $this->assertFalse($result['success']);
    }
    
    public function testSendCodeValidationMissingCodeType() {
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        
        $input = json_encode(['act' => 'sendCode', 'email' => 'test@example.com']);
        
        ob_start();
        try {
            include __DIR__ . '/../httpdocs/api/auth.php';
        } catch (Exception $e) {
        }
        $output = ob_get_clean();
        
        $result = json_decode($output, true);
        $this->assertFalse($result['success']);
    }
    
    public function testSendCodeValidationInvalidCodeType() {
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        
        $input = json_encode(['act' => 'sendCode', 'email' => 'test@example.com', 'codeType' => 'invalid']);
        
        ob_start();
        try {
            include __DIR__ . '/../httpdocs/api/auth.php';
        } catch (Exception $e) {
        }
        $output = ob_get_clean();
        
        $result = json_decode($output, true);
        $this->assertFalse($result['success']);
    }
    
    public function testCheckAndRegisterValidationMissingFields() {
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        
        $input = json_encode(['act' => 'checkAndRegister', 'email' => 'test@example.com']);
        
        ob_start();
        try {
            include __DIR__ . '/../httpdocs/api/auth.php';
        } catch (Exception $e) {
        }
        $output = ob_get_clean();
        
        $result = json_decode($output, true);
        $this->assertFalse($result['success']);
    }
    
    public function testCheckAndResetPasswordValidationMissingFields() {
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        
        $input = json_encode(['act' => 'checkAndResetPassword', 'email' => 'test@example.com']);
        
        ob_start();
        try {
            include __DIR__ . '/../httpdocs/api/auth.php';
        } catch (Exception $e) {
        }
        $output = ob_get_clean();
        
        $result = json_decode($output, true);
        $this->assertFalse($result['success']);
    }
    
    public function testUnknownActionReturnsError() {
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        
        $input = json_encode(['act' => 'unknownAction']);
        
        ob_start();
        try {
            include __DIR__ . '/../httpdocs/api/auth.php';
        } catch (Exception $e) {
        }
        $output = ob_get_clean();
        
        $result = json_decode($output, true);
        $this->assertFalse($result['success']);
        $this->assertEquals('Unknown action', $result['message']);
    }
}
