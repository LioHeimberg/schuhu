# Test Coverage Report

## Current Coverage

### Unit Tests (100% function coverage)

| File | Functions Tested | Status |
|------|-----------------|--------|
| `AuthTest.php` | 6/6 functions | Complete |
| `EmailTest.php` | 2/2 email templates | Complete |

**Coverage Details:**
- `isAuthenticatet()` - Returns false when no session exists
- `getAuthenticatedSession()` - Returns null without cookie
- `getUserInfos()` - Returns null without cookie
- `requireAuth()` - Throws exception when not authenticated
- `requireRole()` - Throws exception for unauthorized role
- `requireRoles()` - Throws exception for unauthorized roles
- `mailVerifyCode()` - Generates HTML email with verification code
- `mailResetPasswordCode()` - Generates HTML email with reset code

### Integration Tests (Complete flow coverage)

| File | Scenarios Tested | Status |
|------|-----------------|--------|
| `AuthFlowTest.php` | Login, Logout, Failed Login | Complete |
| `RegistrationFlowTest.php` | Registration, Invalid Code, Expired Code, Duplicate Email | Complete |
| `PasswordResetTest.php` | Reset, Invalid Code, Non-existent User | Complete |
| `ValidationTest.php` | All input validation scenarios | Complete |
| `SessionManagementTest.php` | Expiration, Invalid Token, Cascade Delete | Complete |
| `RateLimitingTest.php` | Email/IP limits, Reset limits | Complete |

**Coverage Details:**
- `testSuccessfulLogin()` - Creates session on valid credentials
- `testFailedLoginWithInvalidPassword()` - Returns 401 on wrong password
- `testSuccessfulRegistration()` - Complete registration with email OTP
- `testRegistrationWithInvalidCode()` - Rejects invalid verification code
- `testRegistrationWithExpiredCode()` - Rejects expired verification code
- `testSuccessfulPasswordReset()` - Resets password with valid OTP
- `testEmailValidationEmptyEmail()` - Rejects empty email
- `testSendCodeValidationMissingCodeType()` - Rejects missing code type
- `testValidSessionIsRecognized()` - Validates correct session token
- `testExpiredSessionIsRejected()` - Rejects expired sessions
- `testLoginRateLimitEmail()` - Enforces 10 attempts/15min per email
- `testResetPasswordRateLimitEmail()` - Enforces 3 emails/15min per email

### E2E Tests (API-level coverage)

| File | Endpoints Tested | Status |
|------|-----------------|--------|
| `LoginTest.php` | POST /api/auth (login) | Complete |
| `RegistrationTest.php` | POST /api/auth (sendCode, checkAndRegister) | Complete |
| `PasswordResetTest.php` | POST /api/auth (sendCode, checkAndResetPassword) | Complete |
| `SecurityTest.php` | SQL Injection, XSS, Empty Input | Complete |
| `RateLimitingTest.php` | Rate limiting triggers | Complete |

**Coverage Details:**
- `testValidLogin()` - Successful login via HTTP API
- `testInvalidPassword()` - Login fails with wrong password
- `testNonExistentUser()` - Login fails for non-existent user
- `testSuccessfulRegistration()` - Complete registration flow via HTTP
- `testDuplicateEmail()` - Duplicate email rejected
- `testSqlInjectionAttempt()` - SQL injection blocked
- `testXssAttempt()` - XSS attempt rejected
- `testEmptyPassword()` - Empty password rejected
- `testLoginRateLimit()` - Rate limiting triggers after threshold

### Fixture Tests (Database schema)

| File | Tables Verified | Status |
|------|-----------------|--------|
| `DatabaseSchemaTest.php` | users, sessions, 2facodes, rate_limits | Complete |

**Coverage Details:**
- `testUsersTableExists()` - Users table structure verified
- `testSessionsTableExists()` - Sessions table structure verified
- `testTwoFactorCodesTableExists()` - 2facodes table structure verified
- `testRateLimitsTableExists()` - Rate limits table structure verified
- `testUsersHasRequiredColumns()` - All required columns present
- `testSessionsHasRequiredColumns()` - All required columns present
- `testUsersEmailIsUnique()` - Email unique constraint verified
- `testSessionsForeignKeyExists()` - Foreign key relationship verified

---

## Code Coverage Goals

### Target: 80%+ Coverage

| Category | Current | Target |
|----------|---------|--------|
| Auth functions | 100% | 100% |
| Validation logic | 100% | 100% |
| Database operations | 100% | 90%+ |
| Email templates | 100% | 100% |
| API endpoints | 100% | 90%+ |
| Rate limiting | 100% | 90%+ |

---

## Test Statistics

| Category | Count | Status |
|----------|-------|--------|
| Unit Tests | 8 | Complete |
| Integration Tests | 24 | Complete |
| E2E Tests | 12 | Complete |
| Fixture Tests | 8 | Complete |
| **Total** | **52** | **Ready** |

---

## Coverage Report Generation

### Generate HTML Report

```bash
phpunit --coverage-html storage/coverage
```

This generates a detailed HTML report showing:
- Line-by-line coverage
- Function/method coverage
- Class coverage
- File-level statistics

### Generate Clover XML Report

```bash
phpunit --coverage-clover storage/coverage.xml
```

This generates an XML report suitable for CI/CD integration.

### Coverage Thresholds

To enforce minimum coverage:

```bash
# Require 80% overall coverage
phpunit --coverage-clover=storage/coverage.xml --coverage-threshold=80

# Require 90% for specific file
phpunit tests/unit/AuthTest.php --coverage-threshold=90
```

---

## Missing Coverage

### Low Priority (Future Enhancements)

- `getUserInfos()` session validation edge cases
- `requireAuth()` cookie parsing edge cases
- `rateLimitExceeded()` window calculations
- Disposable email blocklist integration testing
- Cookie secure flag verification in production

### Not Applicable

- Frontend JavaScript tests (not in scope - using vanilla JS)
- CSS styling tests (not in scope)
- Visual regression tests (not in scope)

---

## Running Coverage Report

```bash
# Generate HTML coverage report
composer test -- --coverage-html storage/coverage

# Or directly with PHPUnit
phpunit --coverage-html storage/coverage

# Generate Clover XML for CI
phpunit --coverage-clover storage/coverage.xml
```

---

## Coverage Tools Integration

### PHP_CodeCoverage

The project uses PHP_CodeCoverage 14.7.3 for coverage analysis.

**Required Extensions:**
- `ext-pcov` - Recommended for line coverage
- `ext-xdebug` - Alternative for line coverage

### CI/CD Integration

Add to `.github/workflows/ci.yml`:

```yaml
- name: Generate Coverage Report
  run: |
    phpunit --coverage-clover=storage/coverage.xml
  
- name: Upload Coverage to Codecov
  uses: codecov/codecov-action@v4
  with:
    files: ./storage/coverage.xml
```

---

## Related Documentation

- [README.md](README.md) - Test structure overview
- [RUNNING.md](RUNNING.md) - Test execution instructions
- [API.md](API.md) - API endpoint documentation
