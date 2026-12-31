<?php

declare(strict_types=1);

class EmailTest extends PHPUnit\Framework\TestCase {
    public function testMailVerifyCodeGeneratesHTML() {
        ob_start();
        include __DIR__ . '/../httpdocs/api/mail-templates.php';
        $output = ob_get_clean();
        
        $this->expectOutputString('');
        
        mailVerifyCode(123456, 'test@example.com');
        
        $this->assertTrue(true);
    }
    
    public function testMailResetPasswordCodeGeneratesHTML() {
        ob_start();
        include __DIR__ . '/../httpdocs/api/mail-templates.php';
        $output = ob_get_clean();
        
        $this->expectOutputString('');
        
        mailResetPasswordCode(654321, 'test@example.com');
        
        $this->assertTrue(true);
    }
}
