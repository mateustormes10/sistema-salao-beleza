<?php $title = 'Fidelidade'; ?>
<div class="page-header"><div><h1>Fidelidade</h1><p>Pontos, cashback e cupons</p></div></div>

<div class="grid grid-2">
  <div class="card">
    <div class="card-header"><h3 class="card-title">Regras</h3></div>
    <div class="card-body">
      <form method="post" action="<?= tenant_url('fidelidade') ?>">
        <?= csrf_field() ?><input type="hidden" name="acao" value="regra">
        <div class="form-group"><label>Pontos por R$ 1</label><input name="pontos_por_real" class="form-control" value="<?= e($regra['pontos_por_real'] ?? 1) ?>"></div>
        <div class="form-group"><label>Cashback %</label><input name="cashback_percentual" class="form-control" value="<?= e($regra['cashback_percentual'] ?? 0) ?>"></div>
        <label><input type="checkbox" name="ativo" value="1" <?= ($regra['ativo']??1)?'checked':'' ?>> Ativo</label>
        <div class="mt-2"><button class="btn btn-primary">Salvar regras</button></div>
      </form>
    </div>
  </div>
  <div class="card">
    <div class="card-header"><h3 class="card-title">Novo cupom</h3></div>
    <div class="card-body">
      <form method="post" action="<?= tenant_url('fidelidade') ?>">
        <?= csrf_field() ?><input type="hidden" name="acao" value="cupom">
        <div class="form-row">
          <div class="form-group"><label>Código</label><input name="codigo" class="form-control" required></div>
          <div class="form-group"><label>Tipo</label><select name="tipo" class="form-control"><option value="percentual">%</option><option value="fixo">R$</option></select></div>
          <div class="form-group"><label>Valor</label><input name="valor" class="form-control" required></div>
        </div>
        <div class="form-group"><label>Descrição</label><input name="descricao" class="form-control"></div>
        <div class="form-row">
          <div class="form-group"><label>Usos máx.</label><input type="number" name="usos_maximos" class="form-control"></div>
          <div class="form-group"><label>Válido até</label><input type="date" name="valido_ate" class="form-control"></div>
        </div>
        <button class="btn btn-primary">Criar cupom</button>
      </form>
    </div>
  </div>
</div>

<div class="grid grid-2 mt-2">
  <div class="card">
    <div class="card-header"><h3 class="card-title">Cupons</h3></div>
    <div class="table-wrap"><table>
      <thead><tr><th>Código</th><th>Valor</th><th>Usos</th><th>Validade</th></tr></thead>
      <tbody>
      <?php foreach ($cupons as $c): ?>
        <tr><td class="fw-700"><?= e($c['codigo']) ?></td><td><?= $c['tipo']==='percentual'?$c['valor'].'%':money($c['valor']) ?></td><td><?= $c['usos_atuais'] ?>/<?= $c['usos_maximos']?:'∞' ?></td><td><?= date_br($c['valido_ate']) ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </div>
  <div class="card">
    <div class="card-header"><h3 class="card-title">Ranking de pontos</h3></div>
    <div class="card-body"><ul class="widget-list">
      <?php foreach ($topClientes as $i=>$c): ?>
        <li><span class="badge badge-primary">#<?= $i+1 ?></span> <strong><?= e($c['nome']) ?></strong> <span class="text-muted"><?= (int)$c['pontos_fidelidade'] ?> pts · <?= money($c['total_gasto']) ?></span></li>
      <?php endforeach; ?>
    </ul></div>
  </div>
</div>
