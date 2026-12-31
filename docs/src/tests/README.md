# Unit Tests

## AuthTest.php
Tests the core authentication functions in isolation:
- `testIsAuthenticatedReturnsFalseForNoSession` - Verifies `isAuthenticatet()` returns false when no session exists
- `testGetAuthenticatedSessionReturnsNullForNoCookie` - Verifies `getAuthenticatedSession()` returns null without cookie
- `testGetUserInfosReturnsNullForNoCookie` - Verifies `getUserInfos()` returns null without cookie
- `testRequireAuthThrowsExceptionWhenNotAuthenticated` - Verifies `requireAuth()` throws exception when not authenticated
- `testRequireRoleThrowsExceptionForWrongRole` - Verifies `requireRole()` throws exception for unauthorized role
- `testRequireRolesThrowsExceptionForUnauthorizedRole` - Verifies `requireRoles()` throws exception for unauthorized roles

## ValidationTest.php
Tests input validation for all API endpoints:
- `testEmailValidationEmptyEmail` - Verifies login fails with empty email
- `testEmailValidationMissingPassword` - Verifies login fails without password
- `testSendCodeValidationMissingEmail` - Verifies sendCode fails without email
- `testSendCodeValidationMissingCodeType` - Verifies sendCode fails without codeType
- `testSendCodeValidationInvalidCodeType` - Verifies sendCode rejects invalid code types
- `testCheckAndRegisterValidationMissingFields` - Verifies registration validation
- `testCheckAndResetPasswordValidationMissingFields` - Verifies password reset validation
- `testUnknownActionReturnsError` - Verifies unknown actions return error response

## EmailTest.php
Tests email template generation:
- `testMailVerifyCodeGeneratesHTML` - Verifies verification email HTML is generated
- `testMailResetPasswordCodeGeneratesHTML` - Verifies password reset email HTML is generated

# Integration Tests

## AuthFlowTest.php
Tests complete authentication flows:
- `testSuccessfulLogin` - Verifies successful login creates session
- `testFailedLoginWithInvalidPassword` - Verifies login fails with wrong password
- `testLogout` - Verifies logout removes session from database

## RegistrationFlowTest.php
Tests user registration flow:
- `testSuccessfulRegistration` - Verifies complete registration with email OTP
- `testRegistrationWithInvalidCode` - Verifies registration fails with invalid code
- `testRegistrationWithExpiredCode` - Verifies registration fails with expired code
- `testDuplicateEmailRegistration` - Verifies registration fails for existing email

## PasswordResetTest.php
Tests password reset flow:
- `testSuccessfulPasswordReset` - Verifies complete password reset with email OTP
- `testPasswordResetWithInvalidCode` - Verifies reset fails with invalid code
- `testPasswordResetForNonExistentUser` - Verifies reset fails for non-existent user

## RateLimitingTest.php
Tests rate limiting functionality:
- `testLoginRateLimitEmail` - Verifies email-based rate limiting on login
- `testLoginRateLimitIp` - Verifies IP-based rate limiting on login
- `testResetPasswordRateLimitEmail` - Verifies email-based rate limiting on password reset
- `testResetPasswordVerifyRateLimit` - Verifies verification rate limiting

## SessionManagementTest.php
Tests session lifecycle management:
- `testSessionExpiration` - Verifies valid session is returned when token exists
- `testInvalidSessionToken` - Verifies invalid tokens return null
- `testLogoutClearsSession` - Verifies logout clears auth cookie
- `testSessionCascadeDeleteOnUserRemoval` - Verifies sessions are deleted when user is removed

# E2E Tests

## LoginTest.php
End-to-end tests for login functionality:
- `testValidLogin` - Verifies successful login via HTTP API
- `testInvalidPassword` - Verifies login fails with wrong password
- `testNonExistentUser` - Verifies login fails for non-existent user

## RegistrationTest.php
End-to-end tests for registration:
- `testSuccessfulRegistration` - Verifies complete registration flow
- `testDuplicateEmail` - Verifies duplicate email is rejected
- `testInvalidCode` - Verifies invalid verification code is rejected

## PasswordResetTest.php
End-to-end tests for password reset:
- `testSuccessfulPasswordReset` - Verifies complete password reset flow
- `testNonExistentUser` - Verifies reset fails for non-existent user
- `testInvalidCode` - Verifies invalid code is rejected

## SecurityTest.php
Security vulnerability tests:
- `testSqlInjectionAttempt` - Verifies SQL injection attempts are blocked
- `testXssAttempt` - Verifies XSS attempts are blocked
- `testEmptyPassword` - Verifies empty passwords are rejected
- `testMissingActParameter` - Verifies missing action parameter is rejected

## RateLimitingTest.php
End-to-end rate limiting tests:
- `testLoginRateLimit` - Verifies rate limiting triggers after threshold
- `testResetPasswordRateLimit` - Verifies password reset rate limiting

# Fixtures

## DatabaseSchemaTest.php
Verifies database schema structure:
- `testUsersTableExists` - Verifies users table exists
- `testSessionsTableExists` - Verifies sessions table exists
- `test2facodesTableExists` - Verifies 2facodes table exists
- `testRateLimitsTableExists` - Verifies rate_limits table exists
- `testUsersHasRequiredColumns` - Verifies users table has all required columns
- `testSessionsHasRequiredColumns` - Verifies sessions table has all required columns
- `testUsersEmailUnique` - Verifies email column is unique
- `testSessionsForeignKey` - Verifies foreign key constraint exists




# General info

### short information:
This project is **handmade**, and the **only** part where *AI* was used is the *testing system*. I created the tests with the help of AI, as I currently consider testing to be a rather minor component of SCHUHU.