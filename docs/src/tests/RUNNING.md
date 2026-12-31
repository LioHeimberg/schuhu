# Running the Tests

## Prerequisites

- PHP 8.5+ installed
- MySQL/MariaDB database running
- Composer (optional, for PHPUnit installation)
- Docker (optional, for containerized testing)

## Setup

### Option 1: Using Docker (Recommended)

The project includes a `docker-compose.yml` file that sets up:
- Apache web server with PHP 8.5
- MariaDB database
- Adminer for database management
- Maildev for email testing

```bash
# Start the services
docker-compose up -d

# Run tests inside the container
docker-compose exec apache vendor/bin/phpunit
```

### Option 2: Local Setup

1. Install PHP 8.5 and Composer
2. Install MySQL/MariaDB
3. Create the database:
   ```sql
   CREATE DATABASE schuhuData;
   CREATE USER 'dev'@'localhost' IDENTIFIED BY 'dev#123';
   GRANT ALL PRIVILEGES ON schuhuData.* TO 'dev'@'localhost';
   FLUSH PRIVILEGES;
   ```
4. Import the schema:
   ```bash
   mysql -u dev -p schuhuData < initdb.d/01-schema.sql
   ```
5. Install PHPUnit:
   ```bash
   composer require --dev phpunit/phpunit
   ```

## Running Tests

### Unit Tests
```bash
vendor/bin/phpunit tests/unit/
```

### Integration Tests
```bash
vendor/bin/phpunit tests/integration/
```

### E2E Tests
```bash
# Ensure the server is running on http://localhost:8080
vendor/bin/phpunit tests/e2e/
```

### All Tests
```bash
vendor/bin/phpunit
```

### Specific Test File
```bash
vendor/bin/phpunit tests/unit/AuthTest.php
```

### With Coverage Report
```bash
vendor/bin/phpunit --coverage-html storage/coverage
```

## Environment Variables

Set these before running tests:

```bash
export ENV=dev
export DB_HOST=localhost
export DB_NAME=schuhuData
export DB_USER=dev
export DB_PASS=dev#123
```

## CI/CD Integration

Add to your `.gitlab-ci.yml` or `.github/workflows/ci.yml`:

```yaml
test:
  script:
    - docker-compose up -d db maildev
    - docker-compose exec apache vendor/bin/phpunit
```

## Troubleshooting

### Database Connection Issues
- Ensure database is running: `docker-compose ps`
- Check connection parameters in `config/database.dev.php`
- Verify database schema is imported

### Session Tests Failing
- Clear existing test data: `DELETE FROM sessions WHERE user_id IN (SELECT id FROM users WHERE email LIKE '%test%')`

### Rate Limiting Tests Failing
- Clear rate limits: `DELETE FROM rate_limits`

### E2E Tests Failing
- Ensure server is running on configured URL
- Check network connectivity between test container and web server
