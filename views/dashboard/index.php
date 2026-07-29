<?php $title = 'Dashboard'; ?>

<div class="page-header">
  <div>
    <h1>Dashboard</h1>
    <p>Olá! Aqui está o resumo do seu salão hoje.</p>
  </div>
  <div class="flex gap-1">
    <a href="?periodo=hoje" class="btn btn-sm <?= ($periodo??'hoje')==='hoje'?'btn-primary':'btn-outline' ?>">Hoje</a>
    <a href="?periodo=mes" class="btn btn-sm <?= ($periodo??'')==='mes'?'btn-primary':'btn-outline' ?>">Este mês</a>
    <a href="?periodo=ano" class="btn btn-sm <?= ($periodo??'')==='ano'?'btn-primary':'btn-outline' ?>">Este ano</a>
  </div>
</div>

<div class="kpi-grid">
  <div class="kpi-card purple">
    <div class="kpi-icon"><i class="fa-solid fa-calendar-check"></i></div>
    <div class="kpi-label">Agendamentos hoje</div>
    <div class="kpi-value"><?= (int)$kpis['agendamentos_hoje'] ?></div>
    <div class="kpi-trend up"><i class="fa-solid fa-arrow-up"></i> <?= (int)$kpis['servicos_realizados'] ?> finalizados</div>
  </div>
  <div class="kpi-card blue">
    <div class="kpi-icon"><i class="fa-solid fa-users"></i></div>
    <div class="kpi-label">Clientes este mês</div>
    <div class="kpi-value"><?= (int)$kpis['clientes_mes'] ?></div>
    <div class="kpi-trend up">Total: <?= (int)$kpis['total_clientes'] ?></div>
  </div>
  <div class="kpi-card green">
    <div class="kpi-icon"><i class="fa-solid fa-dollar-sign"></i></div>
    <div class="kpi-label">Faturamento (mês)</div>
    <div class="kpi-value" style="font-size:1.35rem"><?= money($kpis['faturamento']) ?></div>
    <div class="kpi-trend up">Hoje: <?= money($kpis['faturamento_hoje']) ?></div>
  </div>
  <div class="kpi-card pink">
    <div class="kpi-icon"><i class="fa-solid fa-chart-line"></i></div>
    <div class="kpi-label">Lucro líquido</div>
    <div class="kpi-value" style="font-size:1.35rem"><?= money($kpis['lucro']) ?></div>
    <div class="kpi-trend <?= $kpis['lucro']>=0?'up':'down' ?>">Despesas: <?= money($kpis['despesas']) ?></div>
  </div>
</div>

<div class="dash-grid">
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">Agenda de hoje</h3>
      <a href="<?= tenant_url('agenda') ?>" class="btn btn-sm btn-outline">Ver agenda</a>
    </div>
    <div class="card-body">
      <?php if (empty($agendaHoje)): ?>
        <div class="empty-state"><i class="fa-regular fa-calendar"></i><p>Nenhum agendamento para hoje.</p></div>
      <?php else: ?>
        <?php foreach ($agendaHoje as $a): ?>
        <div class="timeline-item">
          <div class="timeline-time"><?= date('H:i', strtotime($a['data_hora'])) ?></div>
          <div class="timeline-info">
            <img class="avatar avatar-sm" src="<?= avatar_url($a['cliente_foto'] ?? null, $a['cliente_nome'] ?? 'C') ?>" alt="">
            <div>
              <h4><?= e($a['cliente_nome'] ?? 'Cliente') ?></h4>
              <span><?= e($a['servico_nome'] ?? 'Serviço') ?> · <?= e($a['funcionario_nome'] ?? '-') ?></span>
            </div>
          </div>
          <div class="flex items-center gap-1">
            <?= status_badge($a['status']) ?>
            <strong class="text-sm"><?= money($a['valor']) ?></strong>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><h3 class="card-title">Receita (7 dias)</h3></div>
    <div class="card-body">
      <canvas id="chartReceita" height="200"></canvas>
    </div>
  </div>
</div>

<div class="dash-grid">
  <div class="card">
    <div class="card-header"><h3 class="card-title">Top serviços</h3></div>
    <div class="card-body">
      <canvas id="chartServicos" height="180"></canvas>
    </div>
  </div>
  <div class="card">
    <div class="card-header"><h3 class="card-title">Resumo rápido</h3></div>
    <div class="card-body">
      <div class="grid grid-2">
        <div><span class="text-muted text-sm">Cancelamentos hoje</span><div class="fw-700"><?= (int)$kpis['cancelamentos'] ?></div></div>
        <div><span class="text-muted text-sm">Novos clientes</span><div class="fw-700"><?= (int)$kpis['novos_clientes'] ?></div></div>
        <div><span class="text-muted text-sm">Faturamento ano</span><div class="fw-700"><?= money($kpis['faturamento_ano']) ?></div></div>
        <div><span class="text-muted text-sm">Serviços feitos</span><div class="fw-700"><?= (int)$kpis['servicos_realizados'] ?></div></div>
      </div>
    </div>
  </div>
</div>

<div class="dash-widgets">
  <div class="card">
    <div class="card-header"><h3 class="card-title">Aniversariantes</h3></div>
    <div class="card-body">
      <ul class="widget-list">
        <?php if (empty($aniversariantes)): ?><li class="text-muted">Nenhum esta semana</li>
        <?php else: foreach ($aniversariantes as $an): ?>
        <li>
          <img class="avatar avatar-sm" src="<?= avatar_url($an['foto'], $an['nome']) ?>" alt="">
          <div><strong><?= e($an['nome']) ?></strong><br><span class="text-xs text-muted"><?= date_br($an['data_nascimento']) ?></span></div>
        </li>
        <?php endforeach; endif; ?>
      </ul>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><h3 class="card-title">Produtos em falta</h3></div>
    <div class="card-body">
      <ul class="widget-list">
        <?php if (empty($produtosFalta)): ?><li class="text-muted">Estoque ok ✓</li>
        <?php else: foreach ($produtosFalta as $p): ?>
        <li>
          <div style="flex:1"><strong><?= e($p['nome']) ?></strong></div>
          <span class="badge badge-danger"><?= (int)$p['quantidade'] ?> un</span>
        </li>
        <?php endforeach; endif; ?>
      </ul>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><h3 class="card-title">Equipe trabalhando</h3></div>
    <div class="card-body">
      <ul class="widget-list">
        <?php if (empty($funcionariosTrabalho)): ?><li class="text-muted">Nenhum agendamento</li>
        <?php else: foreach ($funcionariosTrabalho as $f): ?>
        <li>
          <img class="avatar avatar-sm" src="<?= avatar_url($f['foto'], $f['nome']) ?>" alt="">
          <div><strong><?= e($f['nome']) ?></strong><br><span class="text-xs text-muted"><?= e($f['cargo'] ?? '') ?></span></div>
        </li>
        <?php endforeach; endif; ?>
      </ul>
    </div>
  </div>
</div>

<?php
$labels7 = [];
$data7 = [];
$map = [];
foreach ($receita7dias as $r) { $map[$r['dia']] = (float)$r['total']; }
for ($i = 6; $i >= 0; $i--) {
  $d = date('Y-m-d', strtotime("-{$i} days"));
  $labels7[] = date('d/m', strtotime($d));
  $data7[] = $map[$d] ?? 0;
}
$servLabels = array_column($topServicos, 'nome') ?: ['Sem dados'];
$servData = array_map('intval', array_column($topServicos, 'total') ?: [0]);
?>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const ctx1 = document.getElementById('chartReceita');
  if (ctx1) new Chart(ctx1, {
    type: 'line',
    data: {
      labels: <?= json_encode($labels7) ?>,
      datasets: [{
        label: 'Receita',
        data: <?= json_encode($data7) ?>,
        borderColor: '#6B46C1',
        backgroundColor: 'rgba(107,70,193,.12)',
        fill: true, tension: .4, borderWidth: 2.5, pointRadius: 4
      }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
  });
  const ctx2 = document.getElementById('chartServicos');
  if (ctx2) new Chart(ctx2, {
    type: 'doughnut',
    data: {
      labels: <?= json_encode($servLabels) ?>,
      datasets: [{
        data: <?= json_encode($servData) ?>,
        backgroundColor: ['#6B46C1','#EC4899','#10B981','#3B82F6','#F59E0B']
      }]
    },
    options: { plugins: { legend: { position: 'bottom' } } }
  });
});
</script>
