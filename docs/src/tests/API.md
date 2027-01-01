# API Endpoint Documentation

## All endpoints use POST method and JSON body

---

## POST /api/auth

### Login
```json
{
  "act": "login",
  "email": "user@example.com",
  "password": "YourPassword123!"
}
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Login successful"
}
```

**Error Responses:**
- 400: Missing email or password
- 401: Invalid credentials
- 429: Rate limit exceeded

---

### Logout
```json
{
  "act": "logout"
}
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Logout successful"
}
```

---

### Send Verification Code (Register/Reset)
```json
{
  "act": "sendCode",
  "email": "user@example.com",
  "codeType": "register"
}
```

**Valid codeType values:**
- `register` - For new user registration
- `resetPassword` - For password reset

**Success Response (200):**
```json
{
  "success": true,
  "message": "Code wurde gesendet"
}
```

**Error Responses:**
- 400: Missing email or codeType
- 401: Email not found (reset) / Already registered (register)
- 406: Disposable email domain blocked
- 429: Rate limit exceeded

---

### Complete Registration
```json
{
  "act": "checkAndRegister",
  "email": "user@example.com",
  "code": "123456",
  "first_name": "John",
  "last_name": "Doe",
  "username": "su.johndoe#123456",
  "password": "YourPassword123!"
}
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Registrierung abgeschlossen!"
}
```

**Error Responses:**
- 400: Missing required fields
- 401: Invalid or expired code

---

### Complete Password Reset
```json
{
  "act": "checkAndResetPassword",
  "email": "user@example.com",
  "code": "123456",
  "password": "NewPassword456!"
}
```

**Success Response (200):**
```json
{
  "success": true,
  "message": "Passwort erfolgreich zurückgesetzt!"
}
```

**Error Responses:**
- 400: Missing required fields
- 401: Invalid or expired code

---

## GET /api/me

Returns authenticated user information.

**Success Response (200):**
```json
{
  "first_name": "John",
  "last_name": "Doe",
  "username": "su.johndoe#123456",
  "email": "user@example.com"
}
```

**Error Responses:**
- 401: Not authenticated

---

## Authentication Cookie

All authenticated endpoints use the `schuhu-token` cookie.

**Cookie Properties:**
- Name: `schuhu-token`
- Value: SHA256 hash of random 32-byte hex string
- Expires: 6 hours (21600 seconds)
- Secure: Yes (HTTPS only in production)
- HttpOnly: Yes
- SameSite: Lax

---

## Rate Limiting

### Login Endpoint
| Key Type | Limit | Window |
|----------|-------|--------|
| Email | 10 attempts | 15 minutes |
| IP Address | 30 attempts | 15 minutes |

### Password Reset - Send Code
| Key Type | Limit | Window |
|----------|-------|--------|
| Email | 3 emails | 15 minutes |
| IP Address | 10 IPs | 15 minutes |

### Password Reset - Verify Code
| Key Type | Limit | Window |
|----------|-------|--------|
| Email | 5 attempts | 10 minutes |
| IP Address | 20 IPs | 10 minutes |

---

## Security Features

### SQL Injection Prevention
- All database queries use prepared statements
- Input validation rejects special characters
- Parameterized queries prevent injection

### XSS Prevention
- Email input is validated and sanitized
- HTML tags in email fields are rejected
- Output encoding on all responses

### Password Security
- Hashing: Argon2id algorithm
- No plaintext passwords in database
- Passwords never logged or exposed in responses

---

## Error Response Format

All errors follow this format:

```json
{
  "success": false,
  "message": "Description of the error"
}
```

### Common Error Messages

| Status | Message | Cause |
|--------|---------|-------|
| 400 | "Missing email" | Email parameter omitted |
| 400 | "Missing password" | Password parameter omitted |
| 400 | "Unknown action" | Invalid `act` value |
| 401 | "Invalid credentials" | Wrong email/password |
| 401 | "Falscher Code" | Wrong verification code |
| 401 | "Abgelaufener Code" | Expired verification code |
| 401 | "Email already registered" | Duplicate registration attempt |
| 429 | "Rate limit exceeded" | Too many requests |

---

## Test Coverage

All API endpoints are tested with:

- Unit tests for individual functions
- Integration tests for complete flows
- E2E tests for HTTP API behavior
- Security tests for vulnerability prevention

See `RUNNING.md` for test execution instructions.
