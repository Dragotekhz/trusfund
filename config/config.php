<?php
declare(strict_types=1);

$railwayDomain = getenv('RAILWAY_PUBLIC_DOMAIN');
$defaultUrl = $railwayDomain ? 'https://' . $railwayDomain : 'http://localhost:8000';

// Support Railway's native MySQL plugin env vars (MYSQLHOST, etc.) or custom DB_* vars
$mysqlHost = getenv('MYSQLHOST') ?: getenv('DB_HOST') ?: '';
$mysqlPort = getenv('MYSQLPORT') ?: getenv('DB_PORT') ?: '3306';
$mysqlDb   = getenv('MYSQLDATABASE') ?: getenv('DB_NAME') ?: 'trustedfunds';
$mysqlUser = getenv('MYSQLUSER') ?: getenv('DB_USER') ?: 'root';
$mysqlPass = getenv('MYSQLPASSWORD') ?: getenv('DB_PASS') ?: '';

$driver = getenv('DB_DRIVER') ?: ($mysqlHost !== '' ? 'mysql' : 'sqlite');

return [
    'app_name' => 'TrustedFundsLtd',
    'app_domain' => 'trustedfundsltd.com',
    'app_url' => getenv('APP_URL') ?: $defaultUrl,
    'support_email' => getenv('SUPPORT_EMAIL') ?: 'support@trustedfundsltd.com',
    'env' => getenv('APP_ENV') ?: ($railwayDomain ? 'production' : 'local'),

    'db' => [
        'driver' => $driver,
        'sqlite_path' => getenv('SQLITE_PATH') ?: (__DIR__ . '/../database/trustedfunds.sqlite'),
        'mysql' => [
            'host' => $mysqlHost !== '' ? $mysqlHost : '127.0.0.1',
            'port' => $mysqlPort,
            'database' => $mysqlDb,
            'username' => $mysqlUser,
            'password' => $mysqlPass,
            'charset' => 'utf8mb4',
        ],
    ],

    // Resend Transactional Email API (set RESEND_API_KEY in Railway Variables)
    'mail' => [
        'resend_api_key' => getenv('RESEND_API_KEY') ?: '',
        'from_address' => getenv('MAIL_FROM') ?: 'noreply@trustedfundsltd.com',
        'from_name' => getenv('MAIL_FROM_NAME') ?: 'TrustedFundsLtd',
    ],

    'session_name' => 'tfl_session',
    'timezone' => 'UTC',
];
