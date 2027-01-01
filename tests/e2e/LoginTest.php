<?php

declare(strict_types=1);

class E2eLoginTest extends ApiTestCase
{
    public function testValidLogin(): void
    {
        $email = $this->uniqueEmail();
        $password = 'TestPassword123!';

        $userId = $this->createUser($email, $password);

        $response = $this->postAuth([
            'act' => 'login',
            'email' => $email,
            'password' => $password
        ]);

        $this->assertSame(200, $response['status']);
        $this->assertTrue($response['body']['success']);

        $stmt = $this->pdo->prepare(
            'SELECT token FROM sessions WHERE user_id = ?'
        );

        $stmt->execute([$userId]);

        $this->assertNotFalse($stmt->fetchColumn());
    }

    public function testInvalidPassword(): void
    {
        $email = $this->uniqueEmail();

        $this->createUser($email);

        $response = $this->postAuth([
            'act' => 'login',
            'email' => $email,
            'password' => 'WrongPassword'
        ]);

        $this->assertSame(401, $response['status']);
        $this->assertFalse($response['body']['success']);
    }

    public function testNonExistentUser(): void
    {
        $response = $this->postAuth([
            'act' => 'login',
            'email' => $this->uniqueEmail(),
            'password' => 'TestPassword123!'
        ]);

        $this->assertSame(401, $response['status']);
        $this->assertFalse($response['body']['success']);
    }
}