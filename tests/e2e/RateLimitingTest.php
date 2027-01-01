<?php

declare(strict_types=1);

class E2eRateLimitingTest extends ApiTestCase
{
    public function testLoginRateLimit(): void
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

    public function testResetPasswordRateLimit(): void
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
}