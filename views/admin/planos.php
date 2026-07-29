<?php
ob_start();
?>
<div class="page-header"><h1>Planos</h1></div>
<div class="grid grid-3">
<?php foreach ($planos as $p): ?>
<div class="card">
  <div class="card-body">
    <form method="post" action="<?= url('superadmin/planos') ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= $p['id'] ?>">
      <div class="form-group"><label>Nome</label><input name="nome" class="form-control" value="<?= e($p['nome']) ?>"></div>
      <div class="form-group"><label>Descrição</label><input name="descricao" class="form-control" value="<?= e($p['descricao']) ?>"></div>
      <div class="form-group"><label>Preço</label><input name="preco" class="form-control" value="<?= e($p['preco']) ?>"></div>
      <div class="form-row">
        <div class="form-group"><label>Clientes</label><input name="limite_clientes" class="form-control" value="<?= e($p['limite_clientes']) ?>"></div>
        <div class="form-group"><label>Funcionários</label><input name="limite_funcionarios" class="form-control" value="<?= e($p['limite_funcionarios']) ?>"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label>Agendamentos</label><input name="limite_agendamentos" class="form-control" value="<?= e($p['limite_agendamentos']) ?>"></div>
        <div class="form-group"><label>Storage MB</label><input name="limite_armazenamento_mb" class="form-control" value="<?= e($p['limite_armazenamento_mb']) ?>"></div>
      </div>
      <label><input type="checkbox" name="destaque" value="1" <?= $p['destaque']?'checked':'' ?>> Destaque</label>
      <label><input type="checkbox" name="ativo" value="1" <?= $p['ativo']?'checked':'' ?>> Ativo</label>
      <div class="mt-2"><button class="btn btn-primary w-full">Salvar</button></div>
    </form>
  </div>
</div>
<?php endforeach; ?>
</div>
<?php
$content = ob_get_clean();
$title = 'Planos';
require BASE_PATH . '/views/admin/_layout.php';
