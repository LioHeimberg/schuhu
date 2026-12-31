<?php

declare(strict_types=1);

require_once __DIR__ . '/../httpdocs/api/auth.php';

class IntegrationSessionManagementTest extends PHPUnit\Framework\TestCase {
    private $pdo;
    
    protected function setUp(): void {
        require_once __DIR__ . '/../httpdocs/config/database.dev.php';
        $this->pdo = $pdo;
        
        $this->pdo->exec("DELETE FROM sessions WHERE user_id IN (SELECT id FROM users WHERE email LIKE '%test%')");
        $this->pdo->exec("DELETE FROM 2facodes WHERE email LIKE '%test%'");
        $this->pdo->exec("DELETE FROM users WHERE email LIKE '%test%'");
        $this->pdo->exec("DELETE FROM rate_limits");
    }
    
    public function testSessionExpiration() {
        $password = 'TestPassword123!';
        $passwordHash = password_hash($password, PASSWORD_ARGON2ID);
        
        $email = 'testsessions@example.com';
        
        $stmt = $this->pdo->prepare("INSERT INTO users (first_name, last_name, username, password_hash, role, email) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['Test', 'User', 'su.testuser#123456', $passwordHash, 'user', $email]);
        
        $userId = $this->pdo->lastInsertId();
        
        $token = bin2hex(random_bytes(32));
        $expiresAt = time() + 21600;
        
        $stmt = $this->pdo->prepare("INSERT INTO sessions (user_id, token, expires_at) VALUES (?, ?, ?)");
        $stmt->execute([$userId, hash('sha256', $token), date('Y-m-d H:i:s', $expiresAt)]);
        
        $_COOKIE['schuhu-token'] = $token;
        
        $session = getAuthenticatedSession();
        
        $this->assertNotNull($session);
        $this->assertEquals($userId, $session['user_id']);
    }
    
    public function testInvalidSessionToken() {
        $password = 'TestPassword123!';
        $passwordHash = password_hash($password, PASSWORD_ARGON2ID);
        
        $email = 'testinvalidtoken@example.com';
        
        $stmt = $this->pdo->prepare("INSERT INTO users (first_name, last_name, username, password_hash, role, email) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['Test', 'User', 'su.testuser#123456', $passwordHash, 'user', $email]);
        
        $userId = $this->pdo->lastInsertId();
        
        $_COOKIE['schuhu-token'] = 'invalidtoken123';
        
        $session = getAuthenticatedSession();
        
        $this->assertNull($session);
    }
    
    public function testLogoutClearsSession() {
        $password = 'TestPassword123!';
        $passwordHash = password_hash($password, PASSWORD_ARGON2ID);
        
        $email = 'testlogoutclear@example.com';
        
        $stmt = $this->pdo->prepare("INSERT INTO users (first_name, last_name, username, password_hash, role, email) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['Test', 'User', 'su.testuser#123456', $passwordHash, 'user', $email]);
        
        $userId = $this->pdo->lastInsertId();
        
        $token = bin2hex(random_bytes(32));
        $expiresAt = time() + 21600;
        
        $stmt = $this->pdo->prepare("INSERT INTO sessions (user_id, token, expires_at) VALUES (?, ?, ?)");
        $stmt->execute([$userId, hash('sha256', $token), date('Y-m-d H:i:s', $expiresAt)]);
        
        $_COOKIE['schuhu-token'] = $token;
        
        clearAuthCookie();
        
        $this->assertEquals('', $_COOKIE['schuhu-token']);
    }
    
    public function testSessionCascadeDeleteOnUserRemoval() {
        $password = 'TestPassword123!';
        $passwordHash = password_hash($password, PASSWORD_ARGON2ID);
        
        $email = 'testcascade@example.com';
        
        $stmt = $this->pdo->prepare("INSERT INTO users (first_name, last_name, username, password_hash, role, email) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['Test', 'User', 'su.testuser#123456', $passwordHash, 'user', $email]);
        
        $userId = $this->pdo->lastInsertId();
        
        $token = bin2hex(random_bytes(32));
        $expiresAt = time() + 21600;
        
        $stmt = $this->pdo->prepare("INSERT INTO sessions (user_id, token, expires_at) VALUES (?, ?, ?)");
        $stmt->execute([$userId, hash('sha256', $token), date('Y-m-d H:i:s', $expiresAt)]);
        
        $stmt = $this->pdo->prepare("SELECT id FROM sessions WHERE user_id = ?");
        $stmt->execute([$userId]);
        $session = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $this->assertNotEmpty($session);
        
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        
        $stmt = $this->pdo->prepare("SELECT id FROM sessions WHERE user_id = ?");
        $stmt->execute([$userId]);
        $session = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $this->assertEmpty($session);
    }
}
