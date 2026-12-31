# Security Testing Guide

## Test Categories

### 1. Authentication Security

#### Login Security
- [ ] Valid credentials grant access
- [ ] Invalid password is rejected
- [ ] Non-existent user is rejected
- [ ] Empty credentials are rejected
- [ ] SQL injection in email/password is blocked
- [ ] Rate limiting after 10 failed attempts
- [ ] IP-based rate limiting (30 attempts/15min)

#### Session Security
- [ ] Session tokens are SHA256 hashed in DB
- [ ] Cookie has httponly flag
- [ ] Cookie has samesite=Lax flag
- [ ] Session expires after 6 hours (21600s)
- [ ] Logout invalidates session immediately
- [ ] Session cascade deletes on user removal

### 2. Registration Security

#### Input Validation
- [ ] Email format validation
- [ ] Password strength (must be hashed with Argon2id)
- [ ] Duplicate email rejection
- [ ] Disposable email blocklist enforcement
- [ ] Username uniqueness

#### OTP Security
- [ ] 6-digit numeric code generation
- [ ] Code expires after 5 minutes (300s)
- [ ] Single-use codes (deleted after use)
- [ ] Invalid code rejection
- [ ] Expired code rejection

### 3. Password Reset Security

#### Reset Flow
- [ ] Email verification before reset
- [ ] Rate limiting (3 emails/15min, 10 IPs/15min)
- [ ] Rate limiting on verification (5/10min, 20 IPs/10min)
- [ ] All existing sessions invalidated after reset
- [ ] Code single-use enforcement

### 4. SQL Injection Prevention

| Test | Vector | Expected Result |
|------|--------|-----------------|
| Login | `' OR '1'='1` | Rejected |
| Login | `'; DROP TABLE users;--` | Rejected |
| Register | `' UNION SELECT * FROM users--` | Rejected |
| Reset | `' OR 1=1;--` | Rejected |

### 5. XSS Prevention

| Test | Vector | Expected Result |
|------|--------|-----------------|
| Input | `<script>alert(1)</script>` | Sanitized/Rejected |
| Input | `javascript:alert(1)` | Sanitized/Rejected |
| Input | `<img src=x onerror=alert(1)>` | Sanitized/Rejected |

### 6. CSRF Protection

- [ ] Session-based authentication (not token-based)
- [ ] SameSite cookie attribute set to Lax
- [ ] No sensitive actions via GET requests
- [ ] POST-only API endpoints

### 7. Rate Limiting

| Endpoint | Limit | Window | Key |
|----------|-------|--------|-----|
| Login (email) | 10 | 15min | Email hash |
| Login (IP) | 30 | 15min | IP hash |
| Reset Code (email) | 3 | 15min | Email hash |
| Reset Code (IP) | 10 | 15min | IP hash |
| Reset Verify (email) | 5 | 10min | Email hash |
| Reset Verify (IP) | 20 | 10min | IP hash |

### 8. Password Security

- [ ] Hashing algorithm: Argon2id
- [ ] No plaintext passwords in DB
- [ ] No password in logs
- [ ] No password in responses

### 9. Email Security

- [ ] HTML email templates generated
- [ ] Plain text fallback provided
- [ ] Disposable email blocklist enforced
- [ ] Code not exposed in URLs
- [ ] Email not stored in session

## Running Security Tests

```bash
# All security tests
vendor/bin/phpunit tests/e2e/SecurityTest.php

# Specific test
vendor/bin/phpunit --filter testSqlInjection tests/e2e/SecurityTest.php
```

## Vulnerability Reporting

See `SECURITY.md` for reporting procedures.
