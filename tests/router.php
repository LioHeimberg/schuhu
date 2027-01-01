<?php

declare(strict_types=1);

putenv('ENV=dev');
putenv('SCHUHU_MAIL_DISABLED=true');

$path = parse_url(
    $_SERVER['REQUEST_URI'],
    PHP_URL_PATH
);

$routes = [
    '/api/auth' => __DIR__ . '/../httpdocs/api/auth.php',
    '/api/me' => __DIR__ . '/../httpdocs/api/me.php'
];

if (isset($routes[$path])) {
    require $routes[$path];
    return true;
}

return false;