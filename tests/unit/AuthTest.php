<?php

declare(strict_types=1);

require_once __DIR__ . '/../httpdocs/api/auth.php';

class AuthTest extends PHPUnit\Framework\TestCase {
    private $pdo;
    
    protected function setUp(): void {
        require_once __DIR__ . '/../httpdocs/config/database.dev.php';
        $this->pdo = $pdo;
        
        $this->pdo->exec("DELETE FROM sessions WHERE user_id IN (SELECT id FROM users WHERE email LIKE '%test%')");
        $this->pdo->exec("DELETE FROM 2facodes WHERE email LIKE '%test%'");
        $this->pdo->exec("DELETE FROM users WHERE email LIKE '%test%'");
        $this->pdo->exec("DELETE FROM rate_limits");
    }
    
    public function testIsAuthenticatedReturnsFalseForNoSession() {
        $_COOKIE = [];
        $result = isAuthenticatet();
        $this->assertFalse($result);
    }
    
    public function testGetAuthenticatedSessionReturnsNullForNoCookie() {
        $_COOKIE = [];
        $result = getAuthenticatedSession();
        $this->assertNull($result);
    }
    
    public function testGetUserInfosReturnsNullForNoCookie() {
        $_COOKIE = [];
        $result = getUserInfos();
        $this->assertNull($result);
    }
    
    public function testRequireAuthThrowsExceptionWhenNotAuthenticated() {
        $_COOKIE = [];
        $this->expectException(Exception::class);
        requireAuth();
    }
    
    public function testRequireRoleThrowsExceptionForWrongRole() {
        $_COOKIE = [];
        $this->expectException(Exception::class);
        requireRole('admin');
    }
    
    public function testRequireRolesThrowsExceptionForUnauthorizedRole() {
        $_COOKIE = [];
        $this->expectException(Exception::class);
        requireRoles(['admin', 'moderator']);
    }
}
