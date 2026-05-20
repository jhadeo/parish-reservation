<?php
function load_env_file($path)
{
    if (!is_readable($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        if (strpos($line, '=') === false) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);

        if ($value !== '' && ((str_starts_with($value, '"') && str_ends_with($value, '"')) || (str_starts_with($value, "'") && str_ends_with($value, "'")))) {
            $value = substr($value, 1, -1);
        }

        if (!array_key_exists($key, $_ENV)) {
            $_ENV[$key] = $value;
        }
        if (!array_key_exists($key, $_SERVER)) {
            $_SERVER[$key] = $value;
        }
        putenv($key . '=' . $value);
    }
}

function env_value($key, $default = null)
{
    $value = getenv($key);
    if ($value === false || $value === '') {
        return $default;
    }

    return $value;
}

load_env_file(__DIR__ . '/.env');

$mailConfig = [
    'host' => env_value('MAIL_HOST', 'smtp.gmail.com'),
    'port' => (int) env_value('MAIL_PORT', '587'),
    'username' => env_value('MAIL_USERNAME', ''),
    'password' => env_value('MAIL_PASSWORD', ''),
    'encryption' => env_value('MAIL_ENCRYPTION', 'tls'),
    'from_address' => env_value('MAIL_FROM_ADDRESS', env_value('MAIL_USERNAME', '')),
    'from_name' => env_value('MAIL_FROM_NAME', 'Ina ng Laging Saklolo Parish'),
];

$dbConfig = [
    'host' => env_value('DB_HOST', 'localhost'),
    'username' => env_value('DB_USERNAME', 'root'),
    'password' => env_value('DB_PASSWORD', ''),
    'name' => env_value('DB_NAME', 'parishdb'),
];
