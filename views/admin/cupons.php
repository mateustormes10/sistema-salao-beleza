<?php
ob_start();
?>
<div class="page-header"><h1>Cupons da plataforma</h1></div>
<div class="grid grid-2">
  <div class="card"><div class="card-body">
    <form method="post" action="<?= url('superadmin/cupons') ?>">
      <?= csrf_field() ?>
      <div class="form-group"><label>Código</label><input name="codigo" class="form-control" required></div>
      <div class="form-group"><label>Descrição</label><input name="descricao" class="form-control"></div>
      <div class="form-row">
        <div class="form-group"><label>Tipo</label><select name="tipo" class="form-control"><option value="percentual">%</option><option value="fixo">R$</option></select></div>
        <div class="form-group"><label>Valor</label><input name="valor" class="form-control" required></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label>Usos máx.</label><input type="number" name="usos_maximos" class="form-control"></div>
        <div class="form-group"><label>Válido até</label><input type="date" name="valido_ate" class="form-control"></div>
      </div>
      <button class="btn btn-primary">Criar</button>
    </form>
  </div></div>
  <div class="card"><div class="table-wrap"><table>
    <thead><tr><th>Código</th><th>Valor</th><th>Usos</th><th>Validade</th></tr></thead>
    <tbody>
    <?php foreach ($cupons as $c): ?>
      <tr><td><?= e($c['codigo']) ?></td><td><?= $c['valor'] ?></td><td><?= $c['usos_atuais'] ?>/<?= $c['usos_maximos']?:'∞' ?></td><td><?= date_br($c['valido_ate']) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table></div></div>
</div>
<?php
$content = ob_get_clean();
$title = 'Cupons';
require BASE_PATH . '/views/admin/_layout.php';
