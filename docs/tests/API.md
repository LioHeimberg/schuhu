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
