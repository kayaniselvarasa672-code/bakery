<?php
/**
 * Duplicate of config.sample.php for convenience.
 * Update the credentials below for your environment.
 */
return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'name' => 'baker_best',
        'user' => 'root',
        'pass' => 'root',
        'charset' => 'utf8mb4',
    ],
    'mail' => [
        'from' => 'orders@example.com',
        'to' => 'hello@bakerbest.com',
        'subject_prefix' => '[Baker Best]',
        'transport' => 'mail', // mail | smtp
        'smtp_host' => 'smtp.example.com',
        'smtp_port' => 587,
        'smtp_user' => 'smtp-user',
        'smtp_pass' => 'smtp-pass',
        'smtp_secure' => 'tls'
    ],
    'admin' => [
        'username' => 'bakeradmin',
        'password' => 'change-this-password'
    ]
];

