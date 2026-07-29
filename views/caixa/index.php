<?php $title = 'Caixa'; ?>
<div class="page-header"><div><h1>Caixa</h1></div></div>

<?php if (!$caixa): ?>
<div class="card" style="max-width:420px">
  <div class="card-body">
    <h3 class="mb-2">Abrir caixa</h3>
    <form method="post" action="<?= tenant_url('caixa/abrir') ?>">
      <?= csrf_field() ?>
      <div class="form-group"><label>Valor de abertura</label><input name="valor_abertura" class="form-control" value="0" required></div>
      <button class="btn btn-primary w-full">Abrir caixa</button>
    </form>
  </div>
</div>
<?php else: ?>
<div class="kpi-grid" style="grid-template-columns:repeat(3,1fr)">
  <div class="kpi-card green"><div class="kpi-label">Status</div><div class="kpi-value" style="font-size:1.2rem"><?= status_badge('aberto') ?></div></div>
  <div class="kpi-card purple"><div class="kpi-label">Abertura</div><div class="kpi-value" style="font-size:1.2rem"><?= money($caixa['valor_abertura']) ?></div></div>
  <div class="kpi-card blue"><div class="kpi-label">Aberto em</div><div class="kpi-value" style="font-size:1rem"><?= date_br($caixa['aberto_em'], true) ?></div></div>
</div>

<div class="grid grid-2">
  <div class="card">
    <div class="card-header"><h3 class="card-title">Movimentar</h3></div>
    <div class="card-body">
      <form method="post" action="<?= tenant_url('caixa/movimentar') ?>">
        <?= csrf_field() ?>
        <div class="form-row">
          <div class="form-group"><label>Tipo</label>
            <select name="tipo" class="form-control">
              <option value="entrada">Entrada</option>
              <option value="saida">Saída</option>
              <option value="sangria">Sangria</option>
              <option value="suprimento">Suprimento</option>
            </select>
          </div>
          <div class="form-group"><label>Valor</label><input name="valor" class="form-control" required></div>
        </div>
        <div class="form-group"><label>Forma</label>
          <select name="forma_pagamento" class="form-control">
            <option value="dinheiro">Dinheiro</option><option value="pix">PIX</option>
            <option value="cartao_credito">Cartão crédito</option><option value="cartao_debito">Cartão débito</option>
          </select>
        </div>
        <div class="form-group"><label>Descrição</label><input name="descricao" class="form-control"></div>
        <button class="btn btn-primary">Registrar</button>
      </form>
      <hr class="mt-3 mb-2" style="border:0;border-top:1px solid var(--border)">
      <form method="post" action="<?= tenant_url('caixa/fechar') ?>">
        <?= csrf_field() ?>
        <div class="form-group"><label>Valor de fechamento (conferência)</label><input name="valor_fechamento" class="form-control" required></div>
        <div class="form-group"><label>Observações</label><textarea name="observacoes" class="form-control" rows="2"></textarea></div>
        <button class="btn btn-danger" data-confirm="Fechar o caixa?">Fechar caixa</button>
      </form>
    </div>
  </div>
  <div class="card">
    <div class="card-header"><h3 class="card-title">Movimentações</h3></div>
    <div class="table-wrap"><table>
      <thead><tr><th>Hora</th><th>Tipo</th><th>Valor</th><th>Forma</th></tr></thead>
      <tbody>
      <?php foreach ($movimentos as $m): ?>
        <tr>
          <td><?= date('H:i', strtotime($m['created_at'])) ?></td>
          <td><span class="badge badge-info"><?= e($m['tipo']) ?></span></td>
          <td><?= money($m['valor']) ?></td>
          <td><?= e($m['forma_pagamento']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </div>
</div>
<?php endif; ?>

<div class="card mt-2">
  <div class="card-header"><h3 class="card-title">Histórico</h3></div>
  <div class="table-wrap"><table>
    <thead><tr><th>ID</th><th>Usuário</th><th>Abertura</th><th>Fechamento</th><th>Diferença</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($historico as $h): ?>
      <tr>
        <td>#<?= $h['id'] ?></td>
        <td><?= e($h['usuario_nome']) ?></td>
        <td><?= money($h['valor_abertura']) ?></td>
        <td><?= $h['valor_fechamento'] !== null ? money($h['valor_fechamento']) : '-' ?></td>
        <td><?= $h['diferenca'] !== null ? money($h['diferenca']) : '-' ?></td>
        <td><?= status_badge($h['status']) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
