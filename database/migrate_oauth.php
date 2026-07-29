<?php
/**
 * Migração: campos OAuth e código público no cliente
 */
require_once __DIR__ . '/../config/app.php';
$config = require __DIR__ . '/../config/database.php';

$pdo = new PDO(
    sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $config['host'], $config['port'], $config['dbname']),
    $config['username'],
    $config['password'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$alters = [
    "ALTER TABLE clientes ADD COLUMN oauth_provider VARCHAR(20) NULL AFTER email",
    "ALTER TABLE clientes ADD COLUMN oauth_id VARCHAR(120) NULL AFTER oauth_provider",
    "ALTER TABLE clientes ADD COLUMN is_guest TINYINT(1) DEFAULT 0 AFTER oauth_id",
    "ALTER TABLE empresas ADD COLUMN codigo_agendamento VARCHAR(32) NULL AFTER slug",
];

foreach ($alters as $sql) {
    try {
        $pdo->exec($sql);
        echo "OK: $sql\n";
    } catch (Throwable $e) {
        echo "SKIP: " . $e->getMessage() . "\n";
    }
}

// Código público tipo Markey para empresas existentes
$empresas = $pdo->query("SELECT id, slug, codigo_agendamento FROM empresas")->fetchAll(PDO::FETCH_ASSOC);
foreach ($empresas as $e) {
    if (empty($e['codigo_agendamento'])) {
        $code = substr(bin2hex(random_bytes(8)), 0, 14);
        $stmt = $pdo->prepare("UPDATE empresas SET codigo_agendamento = ? WHERE id = ?");
        $stmt->execute([$code, $e['id']]);
        echo "CODE {$e['slug']}: $code\n";
    }
}

try {
    $pdo->exec("CREATE UNIQUE INDEX uk_empresa_oauth ON clientes (empresa_id, oauth_provider, oauth_id)");
} catch (Throwable $e) {
    echo "SKIP index: " . $e->getMessage() . "\n";
}

echo "DONE\n";
