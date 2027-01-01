<?php

declare(strict_types=1);

class DatabaseSchemaTest extends ApiTestCase
{
    public function testUsersTableExists(): void
    {
        $this->assertTableExists('users');
    }

    public function testSessionsTableExists(): void
    {
        $this->assertTableExists('sessions');
    }

    public function testTwoFactorCodesTableExists(): void
    {
        $this->assertTableExists('2facodes');
    }

    public function testRateLimitsTableExists(): void
    {
        $this->assertTableExists('rate_limits');
    }

    public function testUsersHasRequiredColumns(): void
    {
        $stmt = $this->pdo->query('SHOW COLUMNS FROM users');
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $required = [
            'id',
            'first_name',
            'last_name',
            'username',
            'password_hash',
            'role',
            'email',
            'last_login',
            'last_logout'
        ];

        foreach ($required as $column) {
            $this->assertContains($column, $columns);
        }
    }

    public function testSessionsHasRequiredColumns(): void
    {
        $stmt = $this->pdo->query('SHOW COLUMNS FROM sessions');
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $required = [
            'id',
            'user_id',
            'token',
            'expires_at',
            'created_at',
            'last_used'
        ];

        foreach ($required as $column) {
            $this->assertContains($column, $columns);
        }
    }

    public function testUsersEmailIsUnique(): void
    {
        $stmt = $this->pdo->query(
            "SELECT COUNT(*)
             FROM information_schema.statistics
             WHERE table_schema = DATABASE()
             AND table_name = 'users'
             AND column_name = 'email'
             AND non_unique = 0"
        );

        $this->assertGreaterThan(0, (int) $stmt->fetchColumn());
    }

    public function testSessionsForeignKeyExists(): void
    {
        $stmt = $this->pdo->query(
            "SELECT COUNT(*)
             FROM information_schema.key_column_usage
             WHERE table_schema = DATABASE()
             AND table_name = 'sessions'
             AND column_name = 'user_id'
             AND referenced_table_name = 'users'
             AND referenced_column_name = 'id'"
        );

        $this->assertGreaterThan(0, (int) $stmt->fetchColumn());
    }

    private function assertTableExists(string $table): void
    {
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*)
             FROM information_schema.tables
             WHERE table_schema = DATABASE()
             AND table_name = ?'
        );

        $stmt->execute([$table]);

        $this->assertGreaterThan(0, (int) $stmt->fetchColumn());
    }
}