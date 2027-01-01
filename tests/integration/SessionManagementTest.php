<?php

declare(strict_types=1);

require_once __DIR__ . '/../../httpdocs/api/auth.php';

class IntegrationSessionManagementTest extends ApiTestCase
{
    public function testValidSessionIsRecognized(): void
    {
        $userId = $this->createUser();
        $token = $this->createSession($userId);

        $_COOKIE[AUTH_COOKIE] = $token;

        $session = getAuthenticatedSession();

        $this->assertNotNull($session);
        $this->assertEquals($userId, $session['user_id']);
    }

    public function testExpiredSessionIsRejected(): void
    {
        $userId = $this->createUser();

        $_COOKIE[AUTH_COOKIE] = $this->createSession(
            $userId,
            time() - 300
        );

        $this->assertNull(getAuthenticatedSession());
    }

    public function testInvalidSessionTokenIsRejected(): void
    {
        $_COOKIE[AUTH_COOKIE] = 'invalidtoken123';

        $this->assertNull(getAuthenticatedSession());
    }

    public function testLogoutDeletesSessionAndExpiresCookie(): void
    {
        $userId = $this->createUser();
        $token = $this->createSession($userId);

        $response = $this->postAuth([
            'act' => 'logout'
        ], $token);

        $this->assertSame(200, $response['status']);
        $this->assertTrue($response['body']['success']);

        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM sessions WHERE user_id = ?'
        );

        $stmt->execute([$userId]);

        $this->assertSame(0, (int) $stmt->fetchColumn());

        $headers = implode("\n", $response['headers']);

        $this->assertStringContainsString(
            'schuhu-token=',
            $headers
        );
    }
}