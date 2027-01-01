<?php

declare(strict_types=1);

class ValidationTest extends ApiTestCase
{
    public function testEmailValidationEmptyEmail(): void
    {
        $response = $this->postAuth([
            'act' => 'login',
            'email' => '',
            'password' => 'TestPassword123!'
        ]);

        $this->assertFalse($response['body']['success']);
    }

    public function testEmailValidationMissingPassword(): void
    {
        $response = $this->postAuth([
            'act' => 'login',
            'email' => $this->uniqueEmail()
        ]);

        $this->assertSame(400, $response['status']);
        $this->assertFalse($response['body']['success']);
    }

    public function testSendCodeValidationMissingEmail(): void
    {
        $response = $this->postAuth([
            'act' => 'sendCode',
            'codeType' => 'register'
        ]);

        $this->assertSame(400, $response['status']);
        $this->assertFalse($response['body']['success']);
    }

    public function testSendCodeValidationMissingCodeType(): void
    {
        $response = $this->postAuth([
            'act' => 'sendCode',
            'email' => $this->uniqueEmail()
        ]);

        $this->assertSame(400, $response['status']);
        $this->assertFalse($response['body']['success']);
    }

    public function testSendCodeValidationInvalidCodeType(): void
    {
        $response = $this->postAuth([
            'act' => 'sendCode',
            'email' => $this->uniqueEmail(),
            'codeType' => 'invalid'
        ]);

        $this->assertSame(400, $response['status']);
        $this->assertFalse($response['body']['success']);
    }

    public function testSendCodeRejectsInvalidEmail(): void
    {
        $response = $this->postAuth([
            'act' => 'sendCode',
            'email' => '<script>alert(1)</script>',
            'codeType' => 'register'
        ]);

        $this->assertSame(400, $response['status']);
        $this->assertFalse($response['body']['success']);
    }

    public function testCheckAndRegisterValidationMissingFields(): void
    {
        $response = $this->postAuth([
            'act' => 'checkAndRegister',
            'email' => $this->uniqueEmail()
        ]);

        $this->assertSame(400, $response['status']);
        $this->assertFalse($response['body']['success']);
    }

    public function testCheckAndResetPasswordValidationMissingFields(): void
    {
        $response = $this->postAuth([
            'act' => 'checkAndResetPassword',
            'email' => $this->uniqueEmail()
        ]);

        $this->assertSame(400, $response['status']);
        $this->assertFalse($response['body']['success']);
    }

    public function testUnknownActionReturnsError(): void
    {
        $response = $this->postAuth([
            'act' => 'unknownAction'
        ]);

        $this->assertSame(400, $response['status']);
        $this->assertFalse($response['body']['success']);

        $this->assertSame(
            'Unknown action',
            $response['body']['message']
        );
    }

    public function testMissingActionReturnsError(): void
    {
        $response = $this->postAuth([
            'email' => $this->uniqueEmail(),
            'password' => 'TestPassword123!'
        ]);

        $this->assertSame(400, $response['status']);
        $this->assertFalse($response['body']['success']);
    }
}