<?php
declare(strict_types=1);

// Credentials are injected by the hosting provider. Never commit real secrets.
$host = getenv('DB_HOST') ?: '127.0.0.1';
$user = getenv('DB_USER') ?: '';
$password = getenv('DB_PASSWORD') ?: '';
$database = getenv('DB_NAME') ?: 'bluelifeharmony';
$port = (int) (getenv('DB_PORT') ?: '3306');
$useTls = getenv('DB_SSL') === '1';
$caPath = getenv('DB_SSL_CA') ?: null;

if ($user === '' || $password === '') {
    http_response_code(503);
    error_log('Blue Life Harmony database is not configured. Set DB_USER and DB_PASSWORD.');
    exit('La base de données n’est pas encore configurée.');
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $lien = mysqli_init();
    $lien->options(MYSQLI_OPT_CONNECT_TIMEOUT, 8);
    if ($useTls) {
        $lien->ssl_set(null, null, $caPath, null, null);
    }
    $flags = $useTls ? MYSQLI_CLIENT_SSL : 0;
    $lien->real_connect($host, $user, $password, $database, $port, null, $flags);
    $lien->set_charset('utf8mb4');
} catch (mysqli_sql_exception $exception) {
    http_response_code(503);
    error_log('Blue Life Harmony database connection failed: ' . $exception->getMessage());
    exit('Le service est momentanément indisponible.');
}
