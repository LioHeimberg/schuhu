# Running Tests

## Prerequisites

- PHP 8.5+ installed
- MySQL/MariaDB database running
- Composer (for running tests)
- curl PHP extension enabled
- pdo_mysql PHP extension enabled

## Setup

### Database Setup

Create the test database:

```sql
CREATE DATABASE schuhu_test;
CREATE USER 'dev'@'localhost' IDENTIFIED BY 'dev#123';
GRANT ALL PRIVILEGES ON schuhu_test.* TO 'dev'@'localhost';
FLUSH PRIVILEGES;
```

Import the schema:

```bash
mysql -u dev -p schuhu_test < initdb.d/01-schema.sql
```

### Install Dependencies

```bash
composer install
```

## Running Tests

### Using Composer (Recommended)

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

### Using PHPUnit Directly

```bash
# Run all tests (uses phpunit.xml configuration)
phpunit

# Run specific test suite
phpunit --testsuite unit
phpunit --testsuite integration
phpunit --testsuite e2e
phpunit --testsuite fixtures

# Run specific test file
phpunit tests/unit/AuthTest.php
phpunit tests/integration/ValidationTest.php
phpunit tests/e2e/SecurityTest.php

# Run specific test method
phpunit --filter testSuccessfulLogin tests/integration/AuthFlowTest.php

# With verbose output
phpunit -v

# With coverage report (HTML)
phpunit --coverage-html storage/coverage

# With coverage report (Clover XML)
phpunit --coverage-clover storage/coverage.xml
```

## Environment Variables

Set these environment variables before running tests:

```bash
export ENV=dev
export DB_HOST=localhost
export DB_NAME=schuhu_test
export DB_USER=dev
export DB_PASS=dev#123
export TEST_BASE_URL=http://localhost:8080
export SCHUHU_MAIL_DISABLED=true
```

### Environment Variable Reference

| Variable | Default | Description |
|----------|---------|-------------|
| `ENV` | `dev` | Environment mode |
| `DB_HOST` | `test-db` | Database host |
| `DB_NAME` | `schuhu_test` | Test database name (MUST be schuhu_test) |
| `DB_USER` | `dev` | Database username |
| `DB_PASS` | `dev#123` | Database password |
| `TEST_BASE_URL` | `http://test-apache` | API base URL for E2E tests |
| `SCHUHU_MAIL_DISABLED` | `true` | Disable email sending during tests |

## Test Database Safety

⚠️ **CRITICAL:** Tests will only run on database named `schuhu_test`. This is enforced in `tests/bootstrap.php` to prevent accidental data loss.

If you need to run tests against a different environment:
1. Create a copy of the schema
2. Use a unique database name following your organization's naming convention
3. Set `DB_NAME` environment variable accordingly

## Test Output

### Unit Tests
```
PHPUnit 13.5.7 by Sebastian Bergmann and contributors.

..                                                                  2 / 2 (100%)

Time: 00:00.001, Memory: 4.00 MB

OK (2 tests, 6 assertions)
```

### Integration Tests
```
PHPUnit 13.5.7 by Sebastian Bergmann and contributors.

....................                                              20 / 20 (100%)

Time: 00:00.523, Memory: 6.00 MB

OK (20 tests, 45 assertions)
```

### E2E Tests
```
PHPUnit 13.5.7 by Sebastian Bergmann and contributors.

............                                                        12 / 12 (100%)

Time: 00:01.234, Memory: 8.00 MB

OK (12 tests, 28 assertions)
```

## CI/CD Integration

### GitHub Actions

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

### GitLab CI

```yaml
test:
  image: php:8.5-cli
  services:
    - mysql:8.0
  variables:
    MYSQL_ROOT_PASSWORD: dev#123
    MYSQL_DATABASE: schuhu_test
    DB_HOST: mysql
  before_script:
    - apt-get update && apt-get install -y libcurl4-openssl-dev libpng-dev libxml2-dev
    - docker-php-ext-install curl pdo_mysql
    - composer install --no-progress
    - mysql -h $DB_HOST -u root -p$MYSQL_ROOT_PASSWORD $MYSQL_DATABASE < initdb.d/01-schema.sql
  script:
    - composer test
```

## Troubleshooting

### Database Connection Issues

**Error:** `SQLSTATE[HY000] [1045] Access denied for user`

**Solution:** Verify database credentials and user permissions:

```sql
GRANT ALL PRIVILEGES ON schuhu_test.* TO 'dev'@'localhost';
FLUSH PRIVILEGES;
```

**Error:** `Unknown database 'schuhu_test'`

**Solution:** Create the database:

```sql
CREATE DATABASE schuhu_test;
```

### Test Refuses to Run

**Error:** `RuntimeException: Tests dürfen nur auf schuhu_test ausgeführt werden.`

**Solution:** This is a safety feature. Ensure `DB_NAME` is set to `schuhu_test`.

### E2E Tests Fail

**Error:** `API request failed: Could not resolve host`

**Solution:** 
1. Ensure web server is running
2. Verify `TEST_BASE_URL` is correct
3. Check network connectivity

### Rate Limiting Tests Fail

**Symptom:** Tests expecting 429 status get 401 instead.

**Solution:** Clear rate limits before test run:

```bash
phpunit --filter testLoginRateLimit tests/integration/RateLimitingTest.php
```

Or manually clear:

```sql
DELETE FROM rate_limits;
```

### Coverage Report Issues

**Error:** `Xdebug not installed`

**Solution:** Install Xdebug or use PCOV:

```bash
# Install PCOV (lighter alternative)
pecl install pcov
echo "extension=pcov.so" >> $(php -r "echo php_ini_loaded_file();")

# Run coverage with PCOV
phpunit --coverage-html storage/coverage
```

### Session Tests Fail

**Symptom:** Session validation tests return unexpected results.

**Solution:** Clear existing test sessions:

```sql
DELETE FROM sessions WHERE user_id IN (
    SELECT id FROM users WHERE email LIKE 'phpunit_%@example.com'
);
```

## Test Configuration

### phpunit.xml

The test configuration defines four test suites:

```xml
<testsuites>
    <testsuite name="unit">
        <directory suffix="Test.php">tests/unit</directory>
    </testsuite>
    <testsuite name="integration">
        <directory suffix="Test.php">tests/integration</directory>
    </testsuite>
    <testsuite name="e2e">
        <directory suffix="Test.php">tests/e2e</directory>
    </testsuite>
    <testsuite name="fixtures">
        <directory suffix="Test.php">tests/fixtures</directory>
    </testsuite>
</testsuites>
```

### bootstrap.php

The bootstrap file sets up the test environment:

1. Sets environment variables for database connection
2. Disables email sending during tests
3. Validates required PHP extensions (curl, pdo_mysql)
4. Requires the ApiTestCase base class

## Best Practices

1. **Always use unique emails** - Use `uniqueEmail()` method to generate unique test data
2. **Clean up after tests** - Tests auto-cleanup, but be aware of rate limits
3. **Set TEST_BASE_URL correctly** - E2E tests need correct API URL
4. **Use composer scripts** - Prefer `composer test` over direct phpunit calls
5. **Run tests in order** - Unit → Integration → E2E for faster feedback

## Related Documentation

- [README.md](README.md) - Test overview and structure
- [API.md](API.md) - API endpoint documentation
- [SECURITY.md](SECURITY.md) - Security testing procedures
- [COVERAGE.md](COVERAGE.md) - Test coverage report
