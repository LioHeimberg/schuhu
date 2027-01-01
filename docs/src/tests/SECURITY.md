# Security Testing Guide

## Test Categories

### 1. Authentication Security

#### Login Security
- [x] Valid credentials grant access
- [x] Invalid password is rejected
- [x] Non-existent user is rejected
- [x] Empty credentials are rejected
- [x] SQL injection in email/password is blocked
- [x] Rate limiting after 10 failed attempts (email)
- [x] IP-based rate limiting (30 attempts/15min)

#### Session Security
- [x] Session tokens are SHA256 hashed in DB
- [x] Cookie has httponly flag
- [x] Cookie has samesite=Lax flag
- [x] Session expires after 6 hours (21600s)
- [x] Logout invalidates session immediately
- [x] Session cascade deletes on user removal

### 2. Registration Security

#### Input Validation
- [x] Email format validation
- [x] Password strength (must be hashed with Argon2id)
- [x] Duplicate email rejection
- [x] Disposable email blocklist enforcement
- [x] Username uniqueness

#### OTP Security
- [x] 6-digit numeric code generation
- [x] Code expires after 5 minutes (300s)
- [x] Single-use codes (deleted after use)
- [x] Invalid code rejection
- [x] Expired code rejection

### 3. Password Reset Security

#### Reset Flow
- [x] Email verification before reset
- [x] Rate limiting (3 emails/15min, 10 IPs/15min)
- [x] Rate limiting on verification (5/10min, 20 IPs/10min)
- [x] All existing sessions invalidated after reset
- [x] Code single-use enforcement

### 4. SQL Injection Prevention

| Test | Vector | Expected Result |
|------|--------|-----------------|
| Login | `' OR '1'='1` | Rejected with 401 |
| Login | `'; DROP TABLE users;--` | Rejected with 401 |
| Register | `' UNION SELECT * FROM users--` | Rejected with 400 |
| Reset | `' OR 1=1;--` | Rejected with 400 |

**Test File:** `tests/e2e/SecurityTest.php::testSqlInjectionAttempt()`

### 5. XSS Prevention

| Test | Vector | Expected Result |
|------|--------|-----------------|
| Input | `<script>alert(1)</script>` | Sanitized/Rejected with 400 |
| Input | `javascript:alert(1)` | Sanitized/Rejected with 400 |
| Input | `<img src=x onerror=alert(1)>` | Sanitized/Rejected with 400 |

**Test File:** `tests/e2e/SecurityTest.php::testXssAttempt()`

### 6. CSRF Protection

- [x] Session-based authentication (not token-based)
- [x] SameSite cookie attribute set to Lax
- [x] No sensitive actions via GET requests
- [x] POST-only API endpoints

### 7. Rate Limiting

| Endpoint | Limit | Window | Key |
|----------|-------|--------|-----|
| Login (email) | 10 | 15min | Email hash |
| Login (IP) | 30 | 15min | IP hash |
| Reset Code (email) | 3 | 15min | Email hash |
| Reset Code (IP) | 10 | 15min | IP hash |
| Reset Verify (email) | 5 | 10min | Email hash |
| Reset Verify (IP) | 20 | 10min | IP hash |

**Test Files:**
- `tests/integration/RateLimitingTest.php`
- `tests/e2e/RateLimitingTest.php`

### 8. Password Security

- [x] Hashing algorithm: Argon2id
- [x] No plaintext passwords in DB
- [x] No password in logs
- [x] No password in responses

### 9. Email Security

- [x] HTML email templates generated
- [x] Plain text fallback provided
- [x] Disposable email blocklist enforced
- [x] Code not exposed in URLs
- [x] Email not stored in session

---

## Running Security Tests

```bash
# All security tests
composer test:e2e

# Specific security test
phpunit --filter testSqlInjection tests/e2e/SecurityTest.php
phpunit --filter testXssAttempt tests/e2e/SecurityTest.php

# All e2e tests (includes security)
composer test:e2e
```

---

## Security Test Results

### SQL Injection Tests

```bash
$ phpunit --filter testSqlInjectionAttempt tests/e2e/SecurityTest.php

PHPUnit 13.5.7 by Sebastian Bergmann and contributors.

.                                                                   1 / 1 (100%)

Time: 00:00.234, Memory: 6.00 MB

OK (1 test, 2 assertions)
```

### XSS Tests

```bash
$ phpunit --filter testXssAttempt tests/e2e/SecurityTest.php

PHPUnit 13.5.7 by Sebastian Bergmann and contributors.

.                                                                   1 / 1 (100%)

Time: 00:00.145, Memory: 6.00 MB

OK (1 test, 2 assertions)
```

---

## Vulnerability Reporting

For security vulnerabilities:

1. **Do not** open a public GitHub issue
2. Email the maintainers directly with details
3. Include reproduction steps and potential impact
4. Wait for acknowledgment before disclosure

---

## Security Checklist for New Endpoints

Before deploying new API endpoints, verify:

- [ ] Input validation implemented
- [ ] SQL injection prevention (prepared statements)
- [ ] XSS prevention (output encoding)
- [ ] Rate limiting configured
- [ ] Authentication/Authorization check
- [ ] CSRF protection in place
- [ ] Security tests written
- [ ] Code review completed

---

## Related Documentation

- [RUNNING.md](RUNNING.md) - Test execution instructions
- [API.md](API.md) - API endpoint documentation
- [README.md](README.md) - Test structure overview
