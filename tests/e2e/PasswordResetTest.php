<?php

class E2ePasswordResetTest {
    private $baseUrl = 'http://localhost:8080';
    
    public function testSuccessfulPasswordReset() {
        $email = 'e2ereset' . time() . '@example.com';
        
        $pdo = $this->getPdo();
        $passwordHash = password_hash('OldPassword123!', PASSWORD_ARGON2ID);
        
        $stmt = $pdo->prepare("DELETE FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $stmt = $pdo->prepare("DELETE FROM 2facodes WHERE email = ?");
        $stmt->execute([$email]);
        
        $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, username, password_hash, role, email) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['Test', 'User', 'su.e2ereset' . time() . '#123456', $passwordHash, 'user', $email]);
        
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
        
        $response = curl_exec($curl);
        curl_close($curl);
        
        $result = json_decode($response, true);
        
        if ($result['success'] !== true) {
            throw new Exception('Send code failed: ' . ($result['message'] ?? 'Unknown error'));
        }
        
        $stmt = $pdo->prepare("SELECT code FROM 2facodes WHERE email = ? AND purpose = 'resetPassword'");
        $stmt->execute([$email]);
        $codeRecord = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$codeRecord) {
            throw new Exception('Code not found in database');
        }
        
        $code = $codeRecord['code'];
        
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $this->baseUrl . '/api/auth');
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode([
            'act' => 'checkAndResetPassword',
            'email' => $email,
            'code' => $code,
            'password' => 'NewPassword456!'
        ]));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        
        $response = curl_exec($curl);
        curl_close($curl);
        
        $result = json_decode($response, true);
        
        if ($result['success'] !== true) {
            throw new Exception('Password reset failed: ' . ($result['message'] ?? 'Unknown error'));
        }
        
        $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!password_verify('NewPassword456!', $user['password_hash'])) {
            throw new Exception('Password was not updated');
        }
    }
    
    public function testNonExistentUser() {
        $email = 'e2enonexistent' . time() . '@example.com';
        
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
        
        $response = curl_exec($curl);
        curl_close($curl);
        
        $result = json_decode($response, true);
        
        if ($result['success'] !== false) {
            throw new Exception('Should have failed for non-existent user');
        }
    }
    
    public function testInvalidCode() {
        $email = 'e2einvalidcode' . time() . '@example.com';
        
        $pdo = $this->getPdo();
        $passwordHash = password_hash('OldPassword123!', PASSWORD_ARGON2ID);
        
        $stmt = $pdo->prepare("DELETE FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, username, password_hash, role, email) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['Test', 'User', 'su.e2einvalidcode' . time() . '#123456', $passwordHash, 'user', $email]);
        
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $this->baseUrl . '/api/auth');
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode([
            'act' => 'checkAndResetPassword',
            'email' => $email,
            'code' => '000000',
            'password' => 'NewPassword456!'
        ]));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        
        $response = curl_exec($curl);
        curl_close($curl);
        
        $result = json_decode($response, true);
        
        if ($result['success'] !== false) {
            throw new Exception('Should have failed with invalid code');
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
