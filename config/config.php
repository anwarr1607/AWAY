<?php
// Environment: development | staging | production
define('APP_ENV', 'development');

$configs = [
    'development' => [
        'db_host' => 'localhost',
        'db_name' => 'pembayaran_spp',
        'db_user' => 'root',
        'db_pass' => '',
        'debug'   => true,
    ],
    'staging' => [
        'db_host' => 'localhost',
        'db_name' => 'pembayaran_spp_staging',
        'db_user' => 'root',
        'db_pass' => '',
        'debug'   => false,
    ],
    'production' => [
        'db_host' => 'localhost',
        'db_name' => 'pembayaran_spp',
        'db_user' => 'spp_user',
        'db_pass' => 'strong_password',
        'debug'   => false,
    ],
];

define('DB_HOST', $configs[APP_ENV]['db_host']);
define('DB_NAME', $configs[APP_ENV]['db_name']);
define('DB_USER', $configs[APP_ENV]['db_user']);
define('DB_PASS', $configs[APP_ENV]['db_pass']);
define('DEBUG',   $configs[APP_ENV]['debug']);

define('APP_NAME', 'Pembayaran SPP');
define('BASE_URL', 'http://localhost/pembayaran_spp/');
