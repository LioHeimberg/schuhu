<?php

declare(strict_types=1);

class E2eRegistrationTest extends ApiTestCase
{
    public function testSuccessfulRegistration(): void
    {
        $email = $this->uniqueEmail();
        $username = $this->uniqueUsername();

        $sendResponse = $this->postAuth([
            'act' => 'sendCode',
            'codeType' => 'register',
            'email' => $email
        ]);

        $this->assertSame(200, $sendResponse['status']);

        $code = $this->getCode($email, 'register');

        $registerResponse = $this->postAuth([
            'act' => 'checkAndRegister',
            'email' => $email,
            'code' => $code,
            'first_name' => 'Test',
            'last_name' => 'User',
            'username' => $username,
            'password' => 'TestPassword123!'
        ]);

        $this->assertSame(200, $registerResponse['status']);
        $this->assertTrue($registerResponse['body']['success']);

        $stmt = $this->pdo->prepare(
            'SELECT id FROM users WHERE email = ?'
        );

        $stmt->execute([$email]);

        $this->assertNotFalse($stmt->fetchColumn());
    }

    public function testDuplicateEmail(): void
    {
        $email = $this->uniqueEmail();

        $this->createUser($email);

        $response = $this->postAuth([
            'act' => 'sendCode',
            'codeType' => 'register',
            'email' => $email
        ]);

        $this->assertSame(401, $response['status']);
        $this->assertFalse($response['body']['success']);
    }
}