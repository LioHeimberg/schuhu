<?php

declare(strict_types=1);

$databaseName = getenv('DB_NAME') ?: 'schuhu_test';

if ($databaseName !== 'schuhu_test') {
    throw new RuntimeException('Tests dürfen nur auf schuhu_test ausgeführt werden.');
}

$settings = [
    'ENV' => 'dev',
    'DB_HOST' => getenv('DB_HOST') ?: '127.0.0.1',
    'DB_NAME' => $databaseName,
    'DB_USER' => getenv('DB_USER') ?: 'dev',
    'DB_PASS' => getenv('DB_PASS') ?: 'dev#123',
    'TEST_BASE_URL' => getenv('TEST_BASE_URL') ?: 'http://127.0.0.1:8080',
    'SCHUHU_MAIL_DISABLED' => 'true'
];

foreach ($settings as $key => $value) {
    putenv($key . '=' . $value);
}

$_SERVER['REQUEST_METHOD'] ??= 'GET';

foreach (['curl', 'pdo_mysql'] as $extension) {
    if (!extension_loaded($extension)) {
        throw new RuntimeException(
            'Missing PHP extension: ' . $extension
        );
    }
}

require_once __DIR__ . '/Support/ApiTestCase.php';