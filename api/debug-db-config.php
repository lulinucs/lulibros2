<?php

/**
 * Script de Debug - Configuração do Banco de Dados
 * 
 * Este script mostra EXATAMENTE de onde estão vindo as configurações do banco
 */

echo "=== DEBUG: Configuração do Banco de Dados ===\n\n";

// 1. Verificar variável ENVIRONMENT
echo "1. VARIÁVEL ENVIRONMENT:\n";
echo "   \$_SERVER['ENVIRONMENT'] = " . ($_SERVER['ENVIRONMENT'] ?? 'NÃO DEFINIDA') . "\n";
echo "   \$_ENV['ENVIRONMENT'] = " . ($_ENV['ENVIRONMENT'] ?? 'NÃO DEFINIDA') . "\n";
echo "   getenv('ENVIRONMENT') = " . (getenv('ENVIRONMENT') ?: 'NÃO DEFINIDA') . "\n";
echo "   Ambiente detectado: " . ($_SERVER['ENVIRONMENT'] ?? $_ENV['ENVIRONMENT'] ?? 'development (padrão)') . "\n\n";

// 2. Carregar env.php para ver o que acontece
echo "2. CARREGANDO env.php...\n";
require_once __DIR__ . '/config/env.php';
echo "   ✅ env.php carregado\n\n";

// 3. Verificar qual arquivo .env foi carregado
$environment = $_SERVER['ENVIRONMENT'] ?? $_ENV['ENVIRONMENT'] ?? 'development';
$envFile = __DIR__ . "/config/{$environment}.env";
echo "3. ARQUIVO .ENV ESPERADO:\n";
echo "   Caminho: {$envFile}\n";
echo "   Existe? " . (file_exists($envFile) ? 'SIM ✅' : 'NÃO ❌') . "\n\n";

// 4. Mostrar valores carregados
echo "4. VALORES CARREGADOS DO .ENV:\n";
echo "   DB_HOST = " . ($_ENV['DB_HOST'] ?? 'NÃO DEFINIDO') . "\n";
echo "   DB_PORT = " . ($_ENV['DB_PORT'] ?? 'NÃO DEFINIDO') . "\n";
echo "   DB_NAME = " . ($_ENV['DB_NAME'] ?? 'NÃO DEFINIDO') . "\n";
echo "   DB_USER = " . ($_ENV['DB_USER'] ?? 'NÃO DEFINIDO') . "\n";
echo "   DB_PASS = " . (empty($_ENV['DB_PASS']) ? '(vazio)' : '***DEFINIDO***') . "\n";
echo "   APP_ENV = " . ($_ENV['APP_ENV'] ?? 'NÃO DEFINIDO') . "\n";
echo "   APP_DEBUG = " . ($_ENV['APP_DEBUG'] ?? 'NÃO DEFINIDO') . "\n\n";

// 5. Verificar o que Database.php vai usar
echo "5. O QUE Database.php VAI USAR:\n";
require_once __DIR__ . '/config/database.php';
$db = new Database();
$reflection = new ReflectionClass($db);
$host = $reflection->getProperty('host');
$port = $reflection->getProperty('port');
$db_name = $reflection->getProperty('db_name');
$username = $reflection->getProperty('username');
$password = $reflection->getProperty('password');

$host->setAccessible(true);
$port->setAccessible(true);
$db_name->setAccessible(true);
$username->setAccessible(true);
$password->setAccessible(true);

echo "   host = " . $host->getValue($db) . "\n";
echo "   port = " . $port->getValue($db) . "\n";
echo "   db_name = " . $db_name->getValue($db) . "\n";
echo "   username = " . $username->getValue($db) . "\n";
echo "   password = " . (empty($password->getValue($db)) ? '(vazio)' : '***DEFINIDO***') . "\n\n";

// 6. Tentar conectar
echo "6. TESTE DE CONEXÃO:\n";
try {
    $conn = $db->getConnection();
    echo "   ✅ CONEXÃO ESTABELECIDA COM SUCESSO!\n";
    echo "   DSN usado: mysql:host=" . $host->getValue($db) . ";port=" . $port->getValue($db) . ";dbname=" . $db_name->getValue($db) . "\n";
} catch (Exception $e) {
    echo "   ❌ ERRO NA CONEXÃO: " . $e->getMessage() . "\n";
}

echo "\n=== FIM DO DEBUG ===\n";

