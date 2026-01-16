<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Core\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

echo "Actualizando contraseña de admin...\n";

try {
    $db = Database::getInstance()->getConnection();
    
    // Generate valid hash for "1234567890"
    $password = '1234567890';
    $hash = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $db->prepare("UPDATE users SET password = :pass WHERE email = 'admin@example.com'");
    $stmt->execute(['pass' => $hash]);
    
    echo "Contraseña actualizada correctamente.\nHash generado: $hash\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
