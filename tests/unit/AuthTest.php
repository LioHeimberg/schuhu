<?php

declare(strict_types=1);

require_once __DIR__ . '/../../httpdocs/api/auth.php';

class AuthTest extends ApiTestCase
{
    public function testIsAuthenticatedReturnsFalseWithoutSession(): void
    {
        $_COOKIE = [];

        $this->assertFalse(isAuthenticatet());
    }

    public function testGetAuthenticatedSessionReturnsNullWithoutCookie(): void
    {
        $_COOKIE = [];

        $this->assertNull(getAuthenticatedSession());
    }

    public function testGetUserInfosReturnsNullWithoutCookie(): void
    {
        $_COOKIE = [];

        $this->assertNull(getUserInfos());
    }

    public function testRequireAuthThrowsWithoutAuthentication(): void
    {
        $_COOKIE = [];

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Unauthorized');

        requireAuth();
    }

    public function testRequireRoleRejectsWrongRole(): void
    {
        $userId = $this->createUser();
        $_COOKIE[AUTH_COOKIE] = $this->createSession($userId);

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Forbidden');

        requireRole('admin');
    }

    public function testRequireRolesRejectsUnauthorizedRole(): void
    {
        $userId = $this->createUser();
        $_COOKIE[AUTH_COOKIE] = $this->createSession($userId);

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Forbidden');

        requireRoles(['admin', 'moderator']);
    }
}