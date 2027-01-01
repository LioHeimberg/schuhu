<?php

declare(strict_types=1);

class IntegrationAuthFlowTest extends ApiTestCase
{
    public function testSuccessfulLogin(): void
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
        $this->assertSame(
            'Login successful',
            $response['body']['message']
        );

        $stmt = $this->pdo->prepare(
            'SELECT token FROM sessions WHERE user_id = ?'
        );

        $stmt->execute([$userId]);

        $this->assertNotFalse($stmt->fetchColumn());
    }

    public function testFailedLoginWithInvalidPassword(): void
    {
        $email = $this->uniqueEmail();

        $this->createUser($email, 'TestPassword123!');

        $response = $this->postAuth([
            'act' => 'login',
            'email' => $email,
            'password' => 'WrongPassword'
        ]);

        $this->assertSame(401, $response['status']);
        $this->assertFalse($response['body']['success']);
    }
}