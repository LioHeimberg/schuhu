<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

requireAuth();

header('Content-Type: application/json; charset=utf-8');
echo json_encode(getUserInfos());