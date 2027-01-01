<?php

declare(strict_types=1);

class IntegrationRegistrationFlowTest extends ApiTestCase
{
    public function testSuccessfulRegistration(): void
    {
        $email = $this->uniqueEmail();

        $sendResponse = $this->postAuth([
            'act' => 'sendCode',
            'codeType' => 'register',
            'email' => $email
        ]);

        $this->assertSame(200, $sendResponse['status']);
        $this->assertTrue($sendResponse['body']['success']);

        $code = $this->getCode($email, 'register');

        $username = $this->uniqueUsername();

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

        $this->assertSame(
            'Registrierung abgeschlossen!',
            $registerResponse['body']['message']
        );

        $stmt = $this->pdo->prepare(
            'SELECT id FROM users WHERE email = ?'
        );

        $stmt->execute([$email]);

        $this->assertNotFalse($stmt->fetchColumn());
    }

    public function testRegistrationWithInvalidCode(): void
    {
        $response = $this->postAuth([
            'act' => 'checkAndRegister',
            'email' => $this->uniqueEmail(),
            'code' => '000000',
            'first_name' => 'Test',
            'last_name' => 'User',
            'username' => $this->uniqueUsername(),
            'password' => 'TestPassword123!'
        ]);

        $this->assertSame(401, $response['status']);
        $this->assertFalse($response['body']['success']);

        $this->assertSame(
            'Falscher Code',
            $response['body']['message']
        );
    }

    public function testRegistrationWithExpiredCode(): void
    {
        $email = $this->uniqueEmail();

        $stmt = $this->pdo->prepare(
            'INSERT INTO `2facodes`
                (email, code, validuntil, purpose)
             VALUES (?, ?, ?, ?)'
        );

        $stmt->execute([
            $email,
            '123456',
            date('Y-m-d H:i:s', time() - 600),
            'register'
        ]);

        $response = $this->postAuth([
            'act' => 'checkAndRegister',
            'email' => $email,
            'code' => '123456',
            'first_name' => 'Test',
            'last_name' => 'User',
            'username' => $this->uniqueUsername(),
            'password' => 'TestPassword123!'
        ]);

        $this->assertSame(401, $response['status']);
        $this->assertFalse($response['body']['success']);

        $this->assertSame(
            'Abgelaufener Code',
            $response['body']['message']
        );
    }
}