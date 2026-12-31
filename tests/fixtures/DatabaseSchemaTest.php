<?php

class DatabaseSchemaTest {
    private $pdo;
    
    public function __construct() {
        require_once __DIR__ . '/../httpdocs/config/database.dev.php';
        $this->pdo = $pdo;
    }
    
    public function testUsersTableExists() {
        $stmt = $this->pdo->query("SHOW TABLES LIKE 'users'");
        $table = $stmt->fetch();
        
        if (!$table) {
            throw new Exception('Users table does not exist');
        }
    }
    
    public function testSessionsTableExists() {
        $stmt = $this->pdo->query("SHOW TABLES LIKE 'sessions'");
        $table = $stmt->fetch();
        
        if (!$table) {
            throw new Exception('Sessions table does not exist');
        }
    }
    
    public function test2facodesTableExists() {
        $stmt = $this->pdo->query("SHOW TABLES LIKE '2facodes'");
        $table = $stmt->fetch();
        
        if (!$table) {
            throw new Exception('2facodes table does not exist');
        }
    }
    
    public function testRateLimitsTableExists() {
        $stmt = $this->pdo->query("SHOW TABLES LIKE 'rate_limits'");
        $table = $stmt->fetch();
        
        if (!$table) {
            throw new Exception('Rate limits table does not exist');
        }
    }
    
    public function testUsersHasRequiredColumns() {
        $stmt = $this->pdo->query("DESCRIBE users");
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        $required = ['id', 'first_name', 'last_name', 'username', 'password_hash', 'role', 'email', 'last_login', 'last_logout'];
        
        foreach ($required as $col) {
            if (!in_array($col, $columns)) {
                throw new Exception("Users table missing column: $col");
            }
        }
    }
    
    public function testSessionsHasRequiredColumns() {
        $stmt = $this->pdo->query("DESCRIBE sessions");
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        $required = ['id', 'user_id', 'token', 'expires_at', 'created_at', 'last_used'];
        
        foreach ($required as $col) {
            if (!in_array($col, $columns)) {
                throw new Exception("Sessions table missing column: $col");
            }
        }
    }
    
    public function testUsersEmailUnique() {
        $stmt = $this->pdo->query("SHOW CREATE TABLE users");
        $create = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (strpos($create['Create Table'], 'UNIQUE KEY `email`') === false) {
            throw new Exception('Users email column is not unique');
        }
    }
    
    public function testSessionsForeignKey() {
        $stmt = $this->pdo->query("SHOW CREATE TABLE sessions");
        $create = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (strpos($create['Create Table'], 'FOREIGN KEY (`user_id`) REFERENCES `users`') === false) {
            throw new Exception('Sessions table missing foreign key constraint');
        }
    }
}
