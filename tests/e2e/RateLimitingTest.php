<?php

class E2eRateLimitingTest {
    private $baseUrl = 'http://localhost:8080';
    
    public function testLoginRateLimit() {
        $email = 'ratelimit' . time() . '@example.com';
        
        $pdo = $this->getPdo();
        $passwordHash = password_hash('TestPassword123!', PASSWORD_ARGON2ID);
        
        $stmt = $pdo->prepare("DELETE FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $stmt = $pdo->prepare("DELETE FROM rate_limits");
        $stmt->execute();
        
        $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, username, password_hash, role, email) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['Test', 'User', 'su.ratelimit' . time() . '#123456', $passwordHash, 'user', $email]);
        
        for ($i = 0; $i < 10; $i++) {
            $this->makeLoginRequest($email, 'WrongPassword');
        }
        
        $response = $this->makeLoginRequest($email, 'WrongPassword');
        $result = json_decode($response, true);
        
        if ($result['success'] !== false || http_response_code() !== 429) {
            throw new Exception('Rate limiting should have been triggered');
        }
    }
    
    public function testResetPasswordRateLimit() {
        $email = 'resetratelimit' . time() . '@example.com';
        
        $pdo = $this->getPdo();
        $passwordHash = password_hash('TestPassword123!', PASSWORD_ARGON2ID);
        
        $stmt = $pdo->prepare("DELETE FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $stmt = $pdo->prepare("DELETE FROM rate_limits");
        $stmt->execute();
        
        $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, username, password_hash, role, email) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['Test', 'User', 'su.ratelimit' . time() . '#123456', $passwordHash, 'user', $email]);
        
        for ($i = 0; $i < 3; $i++) {
            $this->makeResetCodeRequest($email);
        }
        
        $response = $this->makeResetCodeRequest($email);
        $result = json_decode($response, true);
        
        if ($result['success'] !== false) {
            throw new Exception('Rate limiting should have been triggered');
        }
    }
    
    private function makeLoginRequest($email, $password) {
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
        
        return curl_exec($curl);
    }
    
    private function makeResetCodeRequest($email) {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $this->baseUrl . '/api/auth');
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode([
            'act' => 'sendCode',
            'codeType' => 'resetPassword',
            'email' => $email
        ]));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        
        return curl_exec($curl);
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
