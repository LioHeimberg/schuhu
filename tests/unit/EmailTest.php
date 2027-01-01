<?php

declare(strict_types=1);

require_once __DIR__ . '/../../httpdocs/api/mail-templates.php';

class EmailTest extends PHPUnit\Framework\TestCase
{
    protected function tearDown(): void
    {
        unset($GLOBALS['SCHUHU_MAIL_TRANSPORT']);

        parent::tearDown();
    }

    public function testMailVerifyCodeGeneratesEmail(): void
    {
        $captured = null;

        $GLOBALS['SCHUHU_MAIL_TRANSPORT'] =
            static function (
                string $email,
                string $subject,
                string $body,
                string $headers
            ) use (&$captured): bool {
                $captured = compact(
                    'email',
                    'subject',
                    'body',
                    'headers'
                );

                return true;
            };

        $result = mailVerifyCode(
            123456,
            'verification@example.com'
        );

        $this->assertTrue($result);
        $this->assertIsArray($captured);
        $this->assertSame(
            'verification@example.com',
            $captured['email']
        );
        $this->assertSame(
            'SCHUHU - Verifizierungscode',
            $captured['subject']
        );
        $this->assertStringContainsString(
            '123456',
            $captured['body']
        );
        $this->assertStringContainsString(
            'text/html',
            $captured['body']
        );
    }

    public function testMailResetPasswordCodeGeneratesEmail(): void
    {
        $captured = null;

        $GLOBALS['SCHUHU_MAIL_TRANSPORT'] =
            static function (
                string $email,
                string $subject,
                string $body,
                string $headers
            ) use (&$captured): bool {
                $captured = compact(
                    'email',
                    'subject',
                    'body',
                    'headers'
                );

                return true;
            };

        $result = mailResetPasswordCode(
            654321,
            'reset@example.com'
        );

        $this->assertTrue($result);
        $this->assertIsArray($captured);
        $this->assertSame(
            'reset@example.com',
            $captured['email']
        );
        $this->assertSame(
            'SCHUHU - Passwort zurücksetzen',
            $captured['subject']
        );
        $this->assertStringContainsString(
            '654321',
            $captured['body']
        );
        $this->assertStringContainsString(
            'text/html',
            $captured['body']
        );
    }
}