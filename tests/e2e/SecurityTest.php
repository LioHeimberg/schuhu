<?php

class E2eSecurityTest {
    private $baseUrl = 'http://localhost:8080';
    
    public function testSqlInjectionAttempt() {
        $email = "test' OR '1'='1";
        $password = "test' OR '1'='1";
        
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
        
        if ($result['success'] === true) {
            throw new Exception('SQL injection should have been blocked');
        }
    }
    
    public function testXssAttempt() {
        $email = '<script>alert("xss")</script>@example.com';
        
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $this->baseUrl . '/api/auth');
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode([
            'act' => 'sendCode',
            'codeType' => 'register',
            'email' => $email
        ]));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        
        $response = curl_exec($curl);
        curl_close($curl);
        
        $result = json_decode($response, true);
        
        if ($result['success'] === true) {
            throw new Exception('XSS attempt should have been blocked');
        }
    }
    
    public function testEmptyPassword() {
        $email = 'test@example.com';
        
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $this->baseUrl . '/api/auth');
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode([
            'act' => 'login',
            'email' => $email,
            'password' => ''
        ]));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        
        $response = curl_exec($curl);
        curl_close($curl);
        
        $result = json_decode($response, true);
        
        if ($result['success'] === true) {
            throw new Exception('Empty password should have been rejected');
        }
    }
    
    public function testMissingActParameter() {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $this->baseUrl . '/api/auth');
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode([
            'email' => 'test@example.com',
            'password' => 'TestPassword123!'
        ]));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        
        $response = curl_exec($curl);
        curl_close($curl);
        
        $result = json_decode($response, true);
        
        if ($result['success'] === true) {
            throw new Exception('Missing act parameter should have been rejected');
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
