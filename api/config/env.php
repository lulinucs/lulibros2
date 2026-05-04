<?php

/**
 * Carrega variáveis de ambiente do arquivo .env
 */

function loadEnv($path) {
    if (!file_exists($path)) {
        throw new Exception("Arquivo .env não encontrado em: " . $path);
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    foreach ($lines as $line) {
        $line = trim($line);
        
        // Ignora comentários e linhas vazias
        if (empty($line) || strpos($line, '#') === 0) {
            continue;
        }

        // Ignora linhas que não têm '='
        if (strpos($line, '=') === false) {
            continue;
        }

        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);

        // Remove aspas se houver
        if ((substr($value, 0, 1) === '"' && substr($value, -1) === '"') ||
            (substr($value, 0, 1) === "'" && substr($value, -1) === "'")) {
            $value = substr($value, 1, -1);
        }

        if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
            putenv(sprintf('%s=%s', $name, $value));
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

// Carrega o arquivo .env na raiz da pasta api
$envFile = __DIR__ . '/../.env';

if (file_exists($envFile)) {
    loadEnv($envFile);
} else {
    // Valores padrão de emergência
    $_ENV['DB_HOST'] = 'localhost';
    $_ENV['DB_PORT'] = '3306';
    $_ENV['DB_NAME'] = 'lulibros';
    $_ENV['DB_USER'] = 'root';
    $_ENV['DB_PASS'] = '';
    $_ENV['APP_ENV'] = 'development';
    $_ENV['APP_DEBUG'] = 'true';
    $_ENV['JWT_SECRET'] = 'lulibros_secret_key_dev';
    $_ENV['SERVER_PORT'] = '8000';
    $_ENV['CORS_ORIGIN'] = 'http://localhost:3000';
}
