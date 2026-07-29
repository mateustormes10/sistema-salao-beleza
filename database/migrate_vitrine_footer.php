<?php
require_once __DIR__ . '/../config/app.php';
$config = require __DIR__ . '/../config/database.php';
$pdo = new PDO(
    sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $config['host'], $config['port'], $config['dbname']),
    $config['username'],
    $config['password'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$cols = [
    "ALTER TABLE empresas ADD COLUMN instagram VARCHAR(180) NULL",
    "ALTER TABLE empresas ADD COLUMN facebook VARCHAR(180) NULL",
    "ALTER TABLE empresas ADD COLUMN tiktok VARCHAR(180) NULL",
    "ALTER TABLE empresas ADD COLUMN footer_texto TEXT NULL",
    "ALTER TABLE empresas ADD COLUMN vitrine_eyebrow VARCHAR(120) NULL",
    "ALTER TABLE empresas ADD COLUMN vitrine_titulo_agendar VARCHAR(120) NULL",
    "ALTER TABLE empresas ADD COLUMN vitrine_subtitulo_agendar VARCHAR(255) NULL",
    "ALTER TABLE empresas ADD COLUMN vitrine_btn_guest VARCHAR(120) NULL",
    "ALTER TABLE empresas ADD COLUMN vitrine_link_cortes VARCHAR(120) NULL",
    "ALTER TABLE empresas ADD COLUMN mostrar_tab_equipe TINYINT(1) DEFAULT 1",
];

foreach ($cols as $sql) {
    try {
        $pdo->exec($sql);
        echo "OK: $sql\n";
    } catch (Throwable $e) {
        echo "SKIP\n";
    }
}

$pdo->exec("UPDATE empresas SET
  vitrine_eyebrow = COALESCE(vitrine_eyebrow, 'Agendamento online'),
  vitrine_titulo_agendar = COALESCE(vitrine_titulo_agendar, 'Agendar horário'),
  vitrine_subtitulo_agendar = COALESCE(vitrine_subtitulo_agendar, 'Entre com a rede social ou continue sem criar conta.'),
  vitrine_btn_guest = COALESCE(vitrine_btn_guest, 'Continuar sem login'),
  vitrine_link_cortes = COALESCE(vitrine_link_cortes, 'Ver nossos cortes →'),
  footer_texto = COALESCE(footer_texto, 'Cuidando da sua beleza com carinho, técnica e os melhores produtos.'),
  mostrar_tab_equipe = COALESCE(mostrar_tab_equipe, 1)
  WHERE slug = 'studio-glamour' OR footer_texto IS NULL");

echo "DONE\n";
