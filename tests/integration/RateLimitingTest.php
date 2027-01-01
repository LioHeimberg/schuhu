<?php

declare(strict_types=1);

class IntegrationRateLimitingTest extends ApiTestCase
{
    public function testLoginRateLimitEmail(): void
    {
        $email = $this->uniqueEmail();

        $this->createUser($email);

        for ($i = 0; $i < 10; $i++) {
            $response = $this->postAuth([
                'act' => 'login',
                'email' => $email,
                'password' => 'WrongPassword'
            ]);

            $this->assertSame(401, $response['status']);
        }

        $response = $this->postAuth([
            'act' => 'login',
            'email' => $email,
            'password' => 'WrongPassword'
        ]);

        $this->assertSame(429, $response['status']);
        $this->assertFalse($response['body']['success']);
    }

    public function testLoginRateLimitIp(): void
    {
        for ($i = 0; $i < 30; $i++) {
            $response = $this->postAuth([
                'act' => 'login',
                'email' => $this->uniqueEmail(),
                'password' => 'WrongPassword'
            ]);

            $this->assertSame(401, $response['status']);
        }

        $response = $this->postAuth([
            'act' => 'login',
            'email' => $this->uniqueEmail(),
            'password' => 'WrongPassword'
        ]);

        $this->assertSame(429, $response['status']);
        $this->assertFalse($response['body']['success']);
    }

    public function testResetPasswordRateLimitEmail(): void
    {
        $email = $this->uniqueEmail();

        $this->createUser($email);

        for ($i = 0; $i < 3; $i++) {
            $response = $this->postAuth([
                'act' => 'sendCode',
                'codeType' => 'resetPassword',
                'email' => $email
            ]);

            $this->assertSame(200, $response['status']);
        }

        $response = $this->postAuth([
            'act' => 'sendCode',
            'codeType' => 'resetPassword',
            'email' => $email
        ]);

        $this->assertSame(429, $response['status']);
        $this->assertFalse($response['body']['success']);
    }

    public function testResetPasswordVerifyRateLimit(): void
    {
        $email = $this->uniqueEmail();

        $this->createUser($email);

        $stmt = $this->pdo->prepare(
            'INSERT INTO `2facodes`
                (email, code, validuntil, purpose)
             VALUES (?, ?, ?, ?)'
        );

        $stmt->execute([
            $email,
            '123456',
            date('Y-m-d H:i:s', time() + 300),
            'resetPassword'
        ]);

        for ($i = 0; $i < 5; $i++) {
            $response = $this->postAuth([
                'act' => 'checkAndResetPassword',
                'email' => $email,
                'code' => '000000',
                'password' => 'NewPassword456!'
            ]);

            $this->assertSame(401, $response['status']);
        }

        $response = $this->postAuth([
            'act' => 'checkAndResetPassword',
            'email' => $email,
            'code' => '000000',
            'password' => 'NewPassword456!'
        ]);

        $this->assertSame(429, $response['status']);
        $this->assertFalse($response['body']['success']);
    }
}