<?php
/**
 * Atualiza textos dos depoimentos da landing (não apaga IDs).
 */
require_once __DIR__ . '/../config/app.php';
$config = require __DIR__ . '/../config/database.php';
$pdo = new PDO(
    sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $config['host'], $config['port'], $config['dbname']),
    $config['username'],
    $config['password'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$updates = [
    ['Amanda Silva', 'Studio Glamour', 'São Paulo / SP', 'Depois que o cliente passou a agendar pelo link, parei de interromper o atendimento para responder WhatsApp. Agenda e financeiro finalmente no mesmo lugar.', 1],
    ['Carlos Mendes', 'Barber King', 'Rio de Janeiro / RJ', 'O chat de agendamento é rápido e os clientes amam não precisar baixar app. No painel eu vejo caixa, comissão e estoque sem planilha.', 2],
    ['Juliana Costa', 'Espaço Bella', 'Belo Horizonte / MG', 'A vitrine personalizada e o mapa no contato passam profissionalismo. Em 14 dias de teste já organizei a equipe toda.', 3],
];

$st = $pdo->prepare('UPDATE depoimentos SET empresa=?, cidade=?, texto=?, avaliacao=5, ativo=1, ordem=? WHERE nome=?');
foreach ($updates as [$nome, $empresa, $cidade, $texto, $ordem]) {
    $st->execute([$empresa, $cidade, $texto, $ordem, $nome]);
    echo "UPD $nome (" . $st->rowCount() . ")\n";
}

$exists = $pdo->query("SELECT id FROM depoimentos WHERE nome='Rafael Souza' LIMIT 1")->fetch();
if (!$exists) {
    $pdo->prepare('INSERT INTO depoimentos (nome, empresa, cidade, texto, avaliacao, ordem, ativo) VALUES (?,?,?,?,5,?,1)')
        ->execute(['Rafael Souza', 'Garagem do Corte', 'Porto Alegre / RS', 'Simples de usar no celular. O cliente escolhe horário sozinho e eu só confirmo na agenda — voltou a paz no salão.', 4]);
    echo "INS Rafael Souza\n";
} else {
    $pdo->prepare('UPDATE depoimentos SET empresa=?, cidade=?, texto=?, ordem=4, ativo=1 WHERE nome=?')
        ->execute(['Garagem do Corte', 'Porto Alegre / RS', 'Simples de usar no celular. O cliente escolhe horário sozinho e eu só confirmo na agenda — voltou a paz no salão.', 'Rafael Souza']);
    echo "UPD Rafael Souza\n";
}

echo "DONE\n";
