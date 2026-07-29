<?php $title = 'Financeiro'; ?>
<div class="page-header">
  <div><h1>Financeiro</h1><p>Contas, fluxo de caixa e lucro</p></div>
  <div class="flex gap-1">
    <form method="get"><input type="month" name="mes" class="form-control" value="<?= e($mes) ?>" onchange="this.form.submit()"></form>
    <button class="btn btn-primary" data-modal="modalLanc"><i class="fa-solid fa-plus"></i> Lançamento</button>
  </div>
</div>

<div class="kpi-grid">
  <div class="kpi-card green"><div class="kpi-icon"><i class="fa-solid fa-arrow-up"></i></div><div class="kpi-label">Receitas</div><div class="kpi-value" style="font-size:1.3rem"><?= money($receitas) ?></div></div>
  <div class="kpi-card pink"><div class="kpi-icon"><i class="fa-solid fa-arrow-down"></i></div><div class="kpi-label">Despesas</div><div class="kpi-value" style="font-size:1.3rem"><?= money($despesas) ?></div></div>
  <div class="kpi-card purple"><div class="kpi-icon"><i class="fa-solid fa-chart-line"></i></div><div class="kpi-label">Lucro líquido</div><div class="kpi-value" style="font-size:1.3rem"><?= money($lucro) ?></div></div>
  <div class="kpi-card blue"><div class="kpi-icon"><i class="fa-solid fa-clock"></i></div><div class="kpi-label">Pendentes</div><div class="kpi-value" style="font-size:1.3rem"><?= money($pendentes) ?></div></div>
</div>

<div class="card mb-2"><div class="card-header"><h3 class="card-title">Fluxo mensal</h3></div><div class="card-body"><canvas id="chartFluxo" height="100"></canvas></div></div>

<div class="card"><div class="table-wrap"><table>
<thead><tr><th>Descrição</th><th>Tipo</th><th>Categoria</th><th>Valor</th><th>Vencimento</th><th>Pagamento</th><th>Forma</th><th>Status</th></tr></thead>
<tbody>
<?php foreach ($lancamentos as $l): ?>
<tr>
  <td><?= e($l['descricao']) ?></td>
  <td><span class="badge <?= $l['tipo']==='receita'?'badge-success':'badge-danger' ?>"><?= e($l['tipo']) ?></span></td>
  <td><?= e($l['categoria_nome'] ?? '-') ?></td>
  <td class="fw-600"><?= money($l['valor']) ?></td>
  <td><?= date_br($l['data_vencimento']) ?></td>
  <td><?= date_br($l['data_pagamento']) ?></td>
  <td><?= e($l['forma_pagamento']) ?></td>
  <td><?= status_badge($l['status']) ?></td>
</tr>
<?php endforeach; ?>
</tbody></table></div></div>

<div class="modal-overlay" id="modalLanc"><div class="modal">
<div class="modal-header"><h3>Novo lançamento</h3><button type="button" data-close-modal class="icon-btn">&times;</button></div>
<form method="post" action="<?= tenant_url('financeiro') ?>"><?= csrf_field() ?>
<div class="modal-body">
  <div class="form-row">
    <div class="form-group"><label>Tipo</label><select name="tipo" class="form-control"><option value="receita">Receita</option><option value="despesa">Despesa</option></select></div>
    <div class="form-group"><label>Categoria</label>
      <select name="categoria_id" class="form-control"><option value="">—</option>
      <?php foreach ($categorias as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['nome']) ?> (<?= $c['tipo'] ?>)</option><?php endforeach; ?>
      </select>
    </div>
  </div>
  <div class="form-group"><label>Descrição</label><input name="descricao" class="form-control" required></div>
  <div class="form-row">
    <div class="form-group"><label>Valor</label><input name="valor" class="form-control" required></div>
    <div class="form-group"><label>Vencimento</label><input type="date" name="data_vencimento" class="form-control" value="<?= date('Y-m-d') ?>"></div>
    <div class="form-group"><label>Pagamento</label><input type="date" name="data_pagamento" class="form-control"></div>
  </div>
  <div class="form-row">
    <div class="form-group"><label>Status</label>
      <select name="status" class="form-control"><option value="pendente">Pendente</option><option value="pago">Pago</option><option value="parcial">Parcial</option></select>
    </div>
    <div class="form-group"><label>Forma</label>
      <select name="forma_pagamento" class="form-control">
        <?php foreach (['dinheiro','pix','cartao_credito','cartao_debito','boleto','cheque','transferencia'] as $f): ?>
          <option value="<?= $f ?>"><?= ucfirst(str_replace('_',' ',$f)) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
</div>
<div class="modal-footer"><button type="button" class="btn btn-ghost" data-close-modal>Cancelar</button><button class="btn btn-primary">Salvar</button></div>
</form></div></div>

<?php
$meses = []; $rec = []; $des = [];
$mapR = []; $mapD = [];
foreach ($fluxo as $f) {
  if ($f['tipo']==='receita') $mapR[$f['mes']] = (float)$f['total'];
  else $mapD[$f['mes']] = (float)$f['total'];
}
for ($i = 11; $i >= 0; $i--) {
  $m = date('Y-m', strtotime("-{$i} months"));
  $meses[] = date('m/Y', strtotime($m.'-01'));
  $rec[] = $mapR[$m] ?? 0;
  $des[] = $mapD[$m] ?? 0;
}
?>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const ctx = document.getElementById('chartFluxo');
  if (!ctx) return;
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: <?= json_encode($meses) ?>,
      datasets: [
        { label: 'Receitas', data: <?= json_encode($rec) ?>, backgroundColor: '#10B981' },
        { label: 'Despesas', data: <?= json_encode($des) ?>, backgroundColor: '#EF4444' }
      ]
    },
    options: { scales: { y: { beginAtZero: true } } }
  });
});
</script>
