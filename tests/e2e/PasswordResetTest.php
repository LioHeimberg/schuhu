<?php

declare(strict_types=1);

class E2ePasswordResetTest extends ApiTestCase
{
    public function testSuccessfulPasswordReset(): void
    {
        $email = $this->uniqueEmail();

        $this->createUser($email, 'OldPassword123!');

        $sendResponse = $this->postAuth([
            'act' => 'sendCode',
            'codeType' => 'resetPassword',
            'email' => $email
        ]);

        $this->assertSame(200, $sendResponse['status']);

        $code = $this->getCode($email, 'resetPassword');

        $resetResponse = $this->postAuth([
            'act' => 'checkAndResetPassword',
            'email' => $email,
            'code' => $code,
            'password' => 'NewPassword456!'
        ]);

        $this->assertSame(200, $resetResponse['status']);
        $this->assertTrue($resetResponse['body']['success']);

        $stmt = $this->pdo->prepare(
            'SELECT password_hash FROM users WHERE email = ?'
        );

        $stmt->execute([$email]);

        $user = $stmt->fetch();

        $this->assertTrue(
            password_verify(
                'NewPassword456!',
                $user['password_hash']
            )
        );
    }

    public function testNonExistentUser(): void
    {
        $response = $this->postAuth([
            'act' => 'sendCode',
            'codeType' => 'resetPassword',
            'email' => $this->uniqueEmail()
        ]);

        $this->assertSame(401, $response['status']);
        $this->assertFalse($response['body']['success']);
    }
}