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

function database_unavailable(string $message): never
{
    http_response_code(503);
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#173b55"><title>Espace personnel — Blue Life Harmony</title><style>
      *{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;background:#eaf2f6;color:#1e3445;font-family:Arial,sans-serif;line-height:1.6}
      main{width:min(100%,520px);padding:clamp(26px,6vw,44px);border:1px solid #e3e9e9;border-radius:22px;background:#fff;box-shadow:0 18px 50px rgba(27,58,75,.09)}
      .eyebrow{margin:0 0 12px;color:#477d9e;font-size:.75rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase}
      h1{margin:0 0 14px;color:#173b55;font-size:clamp(1.8rem,5vw,2.3rem);line-height:1.2}
      p{color:#617382}a{display:inline-block;margin-top:12px;padding:11px 18px;border-radius:999px;background:#173b55;color:#fff;text-decoration:none;font-weight:700}
      a:hover{background:#477d9e}
    </style></head><body><main><p class="eyebrow">Blue Life Harmony · Espace personnel</p><h1>Espace personnel momentanément indisponible.</h1><p>' . htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p><p>Les pages publiques du site restent accessibles. L’accès aux comptes sera activé dès que la base de données sera configurée.</p><a href="/">Retour à l’accueil</a></main></body></html>';
    exit;
}

if ($user === '' || $password === '') {
    error_log('Blue Life Harmony database is not configured. Set DB_USER and DB_PASSWORD.');
    database_unavailable('La base de données n’est pas encore configurée.');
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
    error_log('Blue Life Harmony database connection failed: ' . $exception->getMessage());
    database_unavailable('La connexion à la base de données est momentanément indisponible.');
}
