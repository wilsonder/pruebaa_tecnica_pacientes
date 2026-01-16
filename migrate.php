<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Core\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

echo "Iniciando migración...\n";

try {
    // Connect without DB name first to create it if not exists
    $host = $_ENV['DB_HOST'] ?? '127.0.0.1';
    $user = $_ENV['DB_USER'] ?? 'root';
    $pass = $_ENV['DB_PASS'] ?? '';
    
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Read SQL file
    $sql = file_get_contents(__DIR__ . '/sql/schema.sql');
    
    // Split by statement if needed or run raw. 
    // PDO can run multiple statements if driver allows, but usually better to split.
    // However, schema.sql has delimiters. Let's try executing it fully if supported.
    // Or just let Database class handle it if the DB exists.
    
    echo "Ejecutando script SQL...\n";
    $pdo->exec($sql);
    
    echo "Migración completada con éxito.\n";
    
} catch (Exception $e) {
    echo "Error en la migración: " . $e->getMessage() . "\n";
}
