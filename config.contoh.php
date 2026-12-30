<?php

$envPath = __DIR__ . '/.env';

if (!is_file($envPath)) {
  throw new RuntimeException('Konfigurasi aplikasi belum tersedia.');
}

$env = parse_ini_file($envPath, false, INI_SCANNER_RAW);

if ($env === false) {
  throw new RuntimeException('Konfigurasi aplikasi belum tersedia.');
}

$requiredKeys = ['APP_MODE', 'DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS'];

foreach ($requiredKeys as $key) {
  if (!array_key_exists($key, $env)) {
    throw new RuntimeException('Konfigurasi aplikasi belum tersedia.');
  }
}

return [
  'mode' => $env['APP_MODE'],
  'db_host' => $env['DB_HOST'],
  'db_name' => $env['DB_NAME'],
  'db_user' => $env['DB_USER'],
  'db_pass' => $env['DB_PASS'],
];
