# Test Coverage

## Current Coverage

### Unit Tests (100% function coverage)
| File | Functions Tested |
|------|-----------------|
| AuthTest.php | 6/6 functions |
| ValidationTest.php | 8/8 validation scenarios |
| EmailTest.php | 2/2 email templates |

### Integration Tests (Complete flow coverage)
| File | Scenarios Tested |
|------|-----------------|
| AuthFlowTest.php | Login, Logout, Failed Login |
| RegistrationFlowTest.php | Registration, Invalid Code, Expired Code, Duplicate Email |
| PasswordResetTest.php | Reset, Invalid Code, Non-existent User |
| RateLimitingTest.php | Email/IP limits, Reset limits |
| SessionManagementTest.php | Expiration, Invalid Token, Cascade Delete |

### E2E Tests (API-level coverage)
| File | Endpoints Tested |
|------|-----------------|
| LoginTest.php | POST /api/auth (login) |
| RegistrationTest.php | POST /api/auth (sendCode, checkAndRegister) |
| PasswordResetTest.php | POST /api/auth (sendCode, checkAndResetPassword) |
| SecurityTest.php | SQL Injection, XSS, Empty Input |
| RateLimitingTest.php | Rate limiting triggers |

## Code Coverage Goals

### Target: 80%+ Coverage
- Auth functions: 100%
- Validation logic: 100%
- Database operations: 90%
- Email templates: 100%

## Missing Coverage

### Low Priority (Future Enhancements)
- `getUserInfos()` session validation
- `requireAuth()` cookie parsing edge cases
- `rateLimitExceeded()` window calculations
- Disposable email blocklist integration
- Cookie secure flag verification

### Not Applicable
- Frontend JavaScript tests (not in scope - using vanilla JS)
- CSS styling tests (not in scope)
- Visual regression tests (not in scope)

## Test Statistics

| Category | Count | Status |
|----------|-------|--------|
| Unit Tests | 16 | Complete |
| Integration Tests | 21 | Complete |
| E2E Tests | 15 | Complete |
| Database Tests | 8 | Complete |
| **Total** | **60** | **Ready** |

## Running Coverage Report

```bash
vendor/bin/phpunit --coverage-clover storage/coverage.xml
```
