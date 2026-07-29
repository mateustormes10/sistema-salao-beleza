<?php
/**
 * BellezaPro - Instalador
 * Acesse: http://localhost/salao-beleza/install.php
 */

$config = require __DIR__ . '/config/database.php';
$messages = [];
$ok = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $dsn = sprintf('mysql:host=%s;port=%s;charset=utf8mb4', $config['host'], $config['port']);
        $pdo = new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);

        $sql = file_get_contents(__DIR__ . '/database/schema.sql');
        $pdo->exec($sql);

        // Super admin
        require_once __DIR__ . '/config/app.php';
        $hash = password_hash(SUPER_ADMIN_PASSWORD, PASSWORD_BCRYPT);
        $pdo->exec("USE bellezapro");
        $stmt = $pdo->prepare("INSERT INTO super_admins (nome, email, senha) VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE senha = VALUES(senha)");
        // email is unique - use insert ignore pattern
        $exists = $pdo->query("SELECT id FROM super_admins WHERE email = " . $pdo->quote(SUPER_ADMIN_EMAIL))->fetch();
        if (!$exists) {
            $stmt = $pdo->prepare("INSERT INTO super_admins (nome, email, senha) VALUES (?, ?, ?)");
            $stmt->execute(['Super Admin', SUPER_ADMIN_EMAIL, $hash]);
        } else {
            $stmt = $pdo->prepare("UPDATE super_admins SET senha = ? WHERE email = ?");
            $stmt->execute([$hash, SUPER_ADMIN_EMAIL]);
        }

        // Demo company Studio Glamour
        $slug = 'studio-glamour';
        $check = $pdo->query("SELECT id FROM empresas WHERE slug = '$slug'")->fetch();
        if (!$check) {
            $plano = $pdo->query("SELECT id FROM planos WHERE codigo='profissional'")->fetch();
            $pdo->prepare("INSERT INTO empresas (slug, nome_salao, nome_fantasia, email, telefone, whatsapp, cidade, estado, cor_principal, plano_id, status, trial_ate, mostrar_landing, dias_uteis, avaliacao)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)")->execute([
                $slug, 'Studio Glamour', 'Studio Glamour', 'contato@studioglamour.com',
                '(11) 99999-0001', '11999990001', 'São Paulo', 'SP', '#6B46C1',
                $plano['id'], 'trial', date('Y-m-d', strtotime('+30 days')), 1,
                json_encode([1,2,3,4,5,6]), 4.9
            ]);
            $empId = (int)$pdo->lastInsertId();
            $adminHash = password_hash('123456', PASSWORD_BCRYPT);
            $pdo->prepare("INSERT INTO usuarios (empresa_id, nome, email, usuario, senha, tipo, cargo, comissao_percentual, ativo, email_confirmado)
                VALUES (?,?,?,?,?,?,?,?,?,?)")->execute([
                $empId, 'Amanda Silva', 'amanda@studioglamour.com', 'amanda', $adminHash,
                'admin', 'Administradora', 0, 1, 1
            ]);

            // Seed categories & services via Empresa model logic inline
            foreach ([
                ['Serviços','receita','#10B981'],['Produtos','receita','#3B82F6'],
                ['Aluguel','despesa','#EF4444'],['Salários','despesa','#F59E0B']
            ] as $c) {
                $pdo->prepare("INSERT INTO categorias_financeiras (empresa_id,nome,tipo,cor) VALUES (?,?,?,?)")
                    ->execute([$empId, $c[0], $c[1], $c[2]]);
            }
            $pdo->prepare("INSERT INTO fidelidade_regras (empresa_id, pontos_por_real, ativo) VALUES (?,?,1)")->execute([$empId, 1]);

            foreach ([
                ['Corte Feminino', 45, 80, '#6B46C1'],
                ['Coloração', 120, 250, '#EC4899'],
                ['Manicure', 40, 45, '#10B981'],
                ['Escova', 60, 70, '#3B82F6'],
                ['Hidratação', 50, 90, '#8B5CF6'],
            ] as $s) {
                $pdo->prepare("INSERT INTO servicos (empresa_id,nome,tempo_minutos,preco,cor,ativo) VALUES (?,?,?,?,?,1)")
                    ->execute([$empId, $s[0], $s[1], $s[2], $s[3]]);
            }

            // Demo clients
            $clientes = [
                ['Mariana Oliveira', '11988880001', '1990-03-15'],
                ['Fernanda Lima', '11988880002', '1988-07-22'],
                ['Patricia Souza', '11988880003', '1995-11-08'],
                ['Camila Rocha', '11988880004', '1992-01-30'],
                ['Beatriz Alves', '11988880005', date('Y-m-d', strtotime('+2 days'))], // birthday soon - fix year
            ];
            // fix birthday to current year month
            $clientes[4][2] = date('Y') . date('-m-d', strtotime('+2 days'));

            foreach ($clientes as $c) {
                $pdo->prepare("INSERT INTO clientes (empresa_id,nome,telefone,whatsapp,data_nascimento,ativo,pontos_fidelidade) VALUES (?,?,?,?,?,1,50)")
                    ->execute([$empId, $c[0], $c[1], $c[1], $c[2]]);
            }

            // Demo appointments today
            $cli = $pdo->query("SELECT id FROM clientes WHERE empresa_id=$empId")->fetchAll(PDO::FETCH_COLUMN);
            $srv = $pdo->query("SELECT id, preco FROM servicos WHERE empresa_id=$empId")->fetchAll();
            $adminId = $pdo->query("SELECT id FROM usuarios WHERE empresa_id=$empId LIMIT 1")->fetchColumn();
            $horarios = ['09:00','10:30','11:00','14:00','15:30','17:00'];
            $status = ['confirmado','confirmado','em_atendimento','agendado','agendado','confirmado'];
            foreach ($horarios as $i => $h) {
                $s = $srv[$i % count($srv)];
                $pdo->prepare("INSERT INTO agendamentos (empresa_id,cliente_id,funcionario_id,servico_id,data_hora,data_fim,tempo_estimado,valor,status,pagamento_status,created_by)
                    VALUES (?,?,?,?,?,?,?,?,?,'pendente',?)")->execute([
                    $empId, $cli[$i % count($cli)], $adminId, $s['id'],
                    date('Y-m-d') . " $h:00",
                    date('Y-m-d H:i:s', strtotime(date('Y-m-d') . " $h:00") + 3600),
                    60, $s['preco'], $status[$i], $adminId
                ]);
            }

            // Demo finance
            $pdo->prepare("INSERT INTO lancamentos (empresa_id,tipo,descricao,valor,data_vencimento,data_pagamento,status,forma_pagamento,created_by)
                VALUES (?,'receita','Faturamento serviços',2850,CURDATE(),CURDATE(),'pago','pix',?)")->execute([$empId, $adminId]);
            $pdo->prepare("INSERT INTO lancamentos (empresa_id,tipo,descricao,valor,data_vencimento,data_pagamento,status,forma_pagamento,created_by)
                VALUES (?,'despesa','Aluguel do salão',1800,CURDATE(),CURDATE(),'pago','transferencia',?)")->execute([$empId, $adminId]);

            for ($d = 6; $d >= 0; $d--) {
                $val = rand(400, 1200);
                $pdo->prepare("INSERT INTO lancamentos (empresa_id,tipo,descricao,valor,data_vencimento,data_pagamento,status,forma_pagamento)
                    VALUES (?,'receita',?, ?, DATE_SUB(CURDATE(), INTERVAL ? DAY), DATE_SUB(CURDATE(), INTERVAL ? DAY), 'pago', 'pix')")
                    ->execute([$empId, "Receita dia -{$d}", $val, $d, $d]);
            }
        }

        $messages[] = ['success', 'Instalação concluída com sucesso!'];
        $messages[] = ['info', 'Super Admin: ' . SUPER_ADMIN_EMAIL . ' / ' . SUPER_ADMIN_PASSWORD];
        $messages[] = ['info', 'Demo: /studio-glamour — amanda@studioglamour.com / 123456'];
        $ok = true;
        file_put_contents(__DIR__ . '/storage/installed.lock', date('c'));
    } catch (Throwable $e) {
        $messages[] = ['error', 'Erro: ' . $e->getMessage()];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Instalar BellezaPro</title>
<style>
body{font-family:system-ui,sans-serif;background:linear-gradient(135deg,#4c1d95,#6b46c1);min-height:100vh;display:flex;align-items:center;justify-content:center;margin:0;padding:20px}
.card{background:#fff;border-radius:20px;padding:40px;max-width:480px;width:100%;box-shadow:0 25px 50px rgba(0,0,0,.25)}
h1{margin:0 0 8px;color:#4c1d95} p{color:#64748b;line-height:1.5}
.btn{background:#6b46c1;color:#fff;border:0;padding:14px 28px;border-radius:12px;font-size:16px;cursor:pointer;width:100%;font-weight:600}
.btn:hover{background:#553c9a}
.msg{padding:12px 16px;border-radius:10px;margin:10px 0;font-size:14px}
.msg.success{background:#d1fae5;color:#065f46}.msg.error{background:#fee2e2;color:#991b1b}.msg.info{background:#ede9fe;color:#5b21b6}
a{color:#6b46c1}
</style>
</head>
<body>
<div class="card">
  <h1>✦ BellezaPro</h1>
  <p>Instalador do sistema SaaS para salões de beleza.</p>
  <?php foreach ($messages as $m): ?>
    <div class="msg <?= $m[0] ?>"><?= htmlspecialchars($m[1]) ?></div>
  <?php endforeach; ?>
  <?php if ($ok): ?>
    <p><a href="index.php">Ir para a página inicial</a> · <a href="studio-glamour/login">Login demo</a> · <a href="superadmin/login">Super Admin</a></p>
  <?php else: ?>
    <p>Isso criará o banco <strong>bellezapro</strong>, tabelas, planos e empresa demo.</p>
    <form method="post"><button class="btn" type="submit">Instalar agora</button></form>
  <?php endif; ?>
</div>
</body>
</html>
