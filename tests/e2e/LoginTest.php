<?php

class E2eLoginTest {
    private $baseUrl = 'http://localhost:8080';
    
    public function testValidLogin() {
        $email = 'e2etest@example.com';
        $password = 'TestPassword123!';
        
        $pdo = $this->getPdo();
        $passwordHash = password_hash($password, PASSWORD_ARGON2ID);
        
        $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, username, password_hash, role, email) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['Test', 'User', 'su.e2etest#123456', $passwordHash, 'user', $email]);
        
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $this->baseUrl . '/api/auth');
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode([
            'act' => 'login',
            'email' => $email,
            'password' => $password
        ]));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        
        $response = curl_exec($curl);
        curl_close($curl);
        
        $result = json_decode($response, true);
        
        if ($result['success'] !== true) {
            throw new Exception('Login failed: ' . ($result['message'] ?? 'Unknown error'));
        }
    }
    
    public function testInvalidPassword() {
        $email = 'e2etest@example.com';
        
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $this->baseUrl . '/api/auth');
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode([
            'act' => 'login',
            'email' => $email,
            'password' => 'WrongPassword'
        ]));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        
        $response = curl_exec($curl);
        curl_close($curl);
        
        $result = json_decode($response, true);
        
        if ($result['success'] !== false) {
            throw new Exception('Should have failed with invalid password');
        }
    }
    
    public function testNonExistentUser() {
        $email = 'nonexistent@example.com';
        
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $this->baseUrl . '/api/auth');
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode([
            'act' => 'login',
            'email' => $email,
            'password' => 'SomePassword'
        ]));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        
        $response = curl_exec($curl);
        curl_close($curl);
        
        $result = json_decode($response, true);
        
        if ($result['success'] !== false) {
            throw new Exception('Should have failed for non-existent user');
        }
    }
    
    private function getPdo() {
        $host = getenv('DB_HOST') ?: 'localhost';
        $dbname = getenv('DB_NAME') ?: 'schuhuData';
        $user = getenv('DB_USER') ?: 'dev';
        $pass = getenv('DB_PASS') ?: 'dev#123';
        
        $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];
        
        return new PDO($dsn, $user, $pass, $options);
    }
}
