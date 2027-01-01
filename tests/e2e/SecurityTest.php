<?php

declare(strict_types=1);

class E2eSecurityTest extends ApiTestCase
{
    public function testSqlInjectionAttempt(): void
    {
        $response = $this->postAuth([
            'act' => 'login',
            'email' => "' OR '1'='1",
            'password' => "' OR '1'='1"
        ]);

        $this->assertSame(401, $response['status']);
        $this->assertFalse($response['body']['success']);
    }

    public function testXssAttempt(): void
    {
        $response = $this->postAuth([
            'act' => 'sendCode',
            'codeType' => 'register',
            'email' => '<script>alert("xss")</script>@example.com'
        ]);

        $this->assertSame(400, $response['status']);
        $this->assertFalse($response['body']['success']);
    }

    public function testEmptyPassword(): void
    {
        $response = $this->postAuth([
            'act' => 'login',
            'email' => $this->uniqueEmail(),
            'password' => ''
        ]);

        $this->assertSame(401, $response['status']);
        $this->assertFalse($response['body']['success']);
    }

    public function testMissingActParameter(): void
    {
        $response = $this->postAuth([
            'email' => $this->uniqueEmail(),
            'password' => 'TestPassword123!'
        ]);

        $this->assertSame(400, $response['status']);
        $this->assertFalse($response['body']['success']);
    }
}