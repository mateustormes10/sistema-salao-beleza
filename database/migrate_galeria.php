<?php
/**
 * Galeria da vitrine do salão (até 8 fotos)
 */
require_once __DIR__ . '/../config/app.php';
$config = require __DIR__ . '/../config/database.php';

$pdo = new PDO(
    sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $config['host'], $config['port'], $config['dbname']),
    $config['username'],
    $config['password'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$pdo->exec("CREATE TABLE IF NOT EXISTS empresa_galeria (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT UNSIGNED NOT NULL,
    ordem TINYINT UNSIGNED NOT NULL DEFAULT 1,
    arquivo VARCHAR(255) NOT NULL,
    titulo VARCHAR(120) DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uk_empresa_ordem (empresa_id, ordem),
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE
) ENGINE=InnoDB");

$pdo->exec("ALTER TABLE empresas ADD COLUMN IF NOT EXISTS slogan VARCHAR(255) NULL AFTER nome_fantasia");
// MariaDB might not support IF NOT EXISTS on ADD COLUMN
try {
    $pdo->exec("ALTER TABLE empresas ADD COLUMN slogan VARCHAR(255) NULL AFTER nome_fantasia");
} catch (Throwable $e) {}

try {
    $pdo->exec("ALTER TABLE empresas ADD COLUMN sobre TEXT NULL AFTER slogan");
} catch (Throwable $e) {}

echo "DONE\n";
