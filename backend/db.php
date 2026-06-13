<?php
declare(strict_types=1);

$config = require __DIR__ . '/config.php';

function get_db(): mysqli
{
    static $conn;

    if ($conn instanceof mysqli) {
        return $conn;
    }

    $config = $GLOBALS['config']['db'];

    $conn = new mysqli(
        $config['host'],
        $config['user'],
        $config['pass'],
        $config['name'],
        (int) $config['port']
    );

    if ($conn->connect_errno) {
        http_response_code(500);
        exit('Database connection failed.');
    }

    $conn->set_charset($config['charset'] ?? 'utf8mb4');

    return $conn;
}

