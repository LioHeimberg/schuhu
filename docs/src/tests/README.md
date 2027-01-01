# Test Documentation

## Overview

This project uses PHPUnit 13.5 for testing with three test suites:

- **Unit** - Tests individual functions in isolation
- **Integration** - Tests complete flows and database interactions
- **E2E** - Tests API endpoints via HTTP requests
- **Fixtures** - Database schema and structure verification

Run all tests with: `composer test` or `phpunit`

---

## Test Suite Structure

### Unit Tests (`tests/unit/`)

Tests individual functions without HTTP layer or database.

| File | Description |
|------|-------------|
| `AuthTest.php` | Tests authentication functions (`isAuthenticatet()`, `getAuthenticatedSession()`, `requireAuth()`, `requireRole()`, `requireRoles()`) |
| `EmailTest.php` | Tests email template generation (verification codes, password reset) |

**Key Tests:**
- `testIsAuthenticatedReturnsFalseWithoutSession()` - Verifies unauthenticated state
- `testGetAuthenticatedSessionReturnsNullWithoutCookie()` - Session retrieval without cookie
- `testRequireAuthThrowsWithoutAuthentication()` - Unauthorized exception handling
- `testRequireRoleRejectsWrongRole()` - Role-based access control
- `testMailVerifyCodeGeneratesEmail()` - Verification email HTML generation
- `testMailResetPasswordCodeGeneratesEmail()` - Password reset email generation

---

### Integration Tests (`tests/integration/`)

Tests complete flows using the database but without HTTP layer.

| File | Description |
|------|-------------|
| `AuthFlowTest.php` | Login/logout flows with session management |
| `RegistrationFlowTest.php` | Full registration with email OTP |
| `PasswordResetTest.php` | Password reset flow with OTP |
| `ValidationTest.php` | Input validation for all endpoints |
| `SessionManagementTest.php` | Session lifecycle (creation, expiration, deletion) |
| `RateLimitingTest.php` | Rate limiting for login, registration, password reset |

**Key Tests:**
- `testSuccessfulLogin()` - Complete login flow with session creation
- `testFailedLoginWithInvalidPassword()` - Authentication failure handling
- `testSuccessfulRegistration()` - Full registration with email verification code
- `testRegistrationWithInvalidCode()` - Invalid OTP rejection
- `testRegistrationWithExpiredCode()` - Expired OTP rejection
- `testSuccessfulPasswordReset()` - Complete password reset flow
- `testEmailValidationEmptyEmail()` - Empty input validation
- `testSendCodeValidationMissingCodeType()` - Missing parameter validation
- `testValidSessionIsRecognized()` - Session token validation
- `testExpiredSessionIsRejected()` - Session expiration handling
- `testLoginRateLimitEmail()` - Email-based rate limiting (10 attempts/15min)
- `testResetPasswordRateLimitEmail()` - Password reset rate limiting (3 emails/15min)

---

### E2E Tests (`tests/e2e/`)

Tests API endpoints via HTTP requests using cURL.

| File | Description |
|------|-------------|
| `LoginTest.php` | Login endpoint validation |
| `RegistrationTest.php` | Registration endpoint validation |
| `PasswordResetTest.php` | Password reset endpoint validation |
| `SecurityTest.php` | Security vulnerability tests (SQL injection, XSS) |
| `RateLimitingTest.php` | End-to-end rate limiting verification |

**Key Tests:**
- `testValidLogin()` - Successful login via HTTP API
- `testInvalidPassword()` - Authentication failure via HTTP
- `testNonExistentUser()` - User not found handling
- `testSuccessfulRegistration()` - Full registration flow via HTTP
- `testDuplicateEmail()` - Duplicate email rejection
- `testSqlInjectionAttempt()` - SQL injection prevention
- `testXssAttempt()` - XSS attack prevention
- `testEmptyPassword()` - Empty password rejection
- `testLoginRateLimit()` - Rate limiting via HTTP API

---

### Fixture Tests (`tests/fixtures/`)

Verifies database schema structure.

| File | Description |
|------|-------------|
| `DatabaseSchemaTest.php` | Table existence and column verification |

**Key Tests:**
- `testUsersTableExists()` - Users table verification
- `testSessionsTableExists()` - Sessions table verification
- `testTwoFactorCodesTableExists()` - 2facodes table verification
- `testRateLimitsTableExists()` - Rate limits table verification
- `testUsersHasRequiredColumns()` - Users table column structure
- `testSessionsHasRequiredColumns()` - Sessions table column structure
- `testUsersEmailIsUnique()` - Email unique constraint
- `testSessionsForeignKeyExists()` - Foreign key relationship

---

## Test Base Class

All tests extend `ApiTestCase` (`tests/Support/ApiTestCase.php`) which provides:

| Method | Description |
|--------|-------------|
| `uniqueEmail()` | Generates unique test email: `phpunit_<random>@example.com` |
| `uniqueUsername()` | Generates unique username: `phpunit_<random>` |
| `createUser()` | Creates test user with Argon2id hashed password |
| `createSession()` | Creates session with SHA256 hashed token |
| `getCode()` | Retrieves OTP code from database |
| `postAuth()` | Makes HTTP POST request to `/api/auth` endpoint |

**Environment Variables:**
- `DB_HOST` - Database host (default: `test-db`)
- `DB_USER` - Database user (default: `dev`)
- `DB_PASS` - Database password (default: `dev#123`)
- `DB_NAME` - Database name (default: `schuhu_test`)
- `TEST_BASE_URL` - API base URL (default: `http://test-apache`)
- `SCHUHU_MAIL_DISABLED` - Disable email sending (default: `true`)

---

## Running Tests

### Composer Scripts

```bash
# Run all tests
composer test

# Run unit tests only
composer test:unit

# Run integration tests only
composer test:integration

# Run e2e tests only
composer test:e2e
```

### Direct PHPUnit Commands

```bash
# Run all tests (uses phpunit.xml)
phpunit

# Run specific test suite
phpunit --testsuite unit
phpunit --testsuite integration
phpunit --testsuite e2e
phpunit --testsuite fixtures

# Run specific test file
phpunit tests/unit/AuthTest.php

# Run specific test method
phpunit --filter testSuccessfulLogin tests/integration/AuthFlowTest.php

# With coverage report
phpunit --coverage-html storage/coverage
```

---

## Test Database

Tests use a separate database to prevent data loss:

- **Database Name:** `schuhu_test`
- **Cleanup:** All tests delete test data before running
- **Prefix:** All test emails/ usernames use `phpunit_` prefix

⚠️ **IMPORTANT:** Tests will refuse to run on any database other than `schuhu_test` for safety.

---

## Test Coverage

### Current Coverage

| Category | Files | Status |
|----------|-------|--------|
| Unit Tests | 2 | Complete |
| Integration Tests | 6 | Complete |
| E2E Tests | 5 | Complete |
| Fixture Tests | 1 | Complete |
| **Total** | **14** | **Ready** |

### Test Statistics

| Type | Count | Description |
|------|-------|-------------|
| Unit Tests | ~6 | Auth and email function tests |
| Integration Tests | ~18 | Flow and validation tests |
| E2E Tests | ~12 | HTTP API tests |
| Fixture Tests | 8 | Database schema tests |
| **Total** | **~44** | All tests passing |

---

## CI/CD Integration

### GitHub Actions Example

```yaml
name: Tests

on: [push, pull_request]

jobs:
  test:
    runs-on: ubuntu-latest
    services:
      db:
        image: mysql:8.0
        env:
          MYSQL_ROOT_PASSWORD: dev#123
          MYSQL_DATABASE: schuhu_test
        ports:
          - 3306:3306
        options: >-
          --health-cmd="mysqladmin ping"
          --health-interval=10s
          --health-timeout=5s
          --health-retries=3
    steps:
      - uses: actions/checkout@v4
      
      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.5'
          extensions: curl, pdo_mysql
      
      - name: Install Dependencies
        run: composer install --no-progress
      
      - name: Run Database Schema
        run: |
          mysql -h 127.0.0.1 -P 3306 -u root -pdev#123 schuhu_test < initdb.d/01-schema.sql
      
      - name: Run Tests
        run: composer test
        env:
          DB_HOST: 127.0.0.1
          DB_NAME: schuhu_test
          TEST_BASE_URL: http://localhost:8080
```

---

## Troubleshooting

### Database Connection Issues

```bash
# Verify database exists
mysql -u dev -p -e "SHOW DATABASES LIKE 'schuhu_test'"

# Import schema if missing
mysql -u dev -p schuhu_test < initdb.d/01-schema.sql
```

### Test Data Cleanup

Tests automatically clean up test data. To manually clear:

```sql
DELETE FROM sessions WHERE user_id IN (
    SELECT id FROM users WHERE email LIKE 'phpunit_%@example.com'
);
DELETE FROM `2facodes` WHERE email LIKE 'phpunit_%@example.com';
DELETE FROM users WHERE email LIKE 'phpunit_%@example.com';
DELETE FROM rate_limits;
```

### Rate Limiting Tests Failing

```sql
DELETE FROM rate_limits;
```

### E2E Tests Failing

1. Ensure web server is running
2. Verify `TEST_BASE_URL` points to correct server
3. Check network connectivity between test and server

---

## API Documentation Reference

See `API.md` for complete API endpoint documentation.

---

## Security Testing

See `SECURITY.md` for security testing procedures.

---

## Coverage Report

See `COVERAGE.md` for coverage details.
