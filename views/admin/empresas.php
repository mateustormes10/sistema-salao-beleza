<?php
ob_start();
?>
<div class="page-header">
  <div><h1>Empresas</h1></div>
  <form method="get" class="flex gap-1"><input name="q" class="form-control" placeholder="Buscar..." value="<?= e($q) ?>"><button class="btn btn-primary">Buscar</button></form>
</div>
<div class="card"><div class="table-wrap"><table>
<thead><tr><th>ID</th><th>Nome</th><th>Slug</th><th>E-mail</th><th>Plano</th><th>Status</th><th>Ações</th></tr></thead>
<tbody>
<?php foreach ($empresas as $e): ?>
<tr>
  <td><?= $e['id'] ?></td>
  <td><?= e($e['nome_fantasia']?:$e['nome_salao']) ?></td>
  <td><a href="<?= url($e['slug'].'/dashboard') ?>" target="_blank"><?= e($e['slug']) ?></a></td>
  <td><?= e($e['email']) ?></td>
  <td><?= e($e['plano_nome']) ?></td>
  <td><?= status_badge($e['status']) ?></td>
  <td>
    <form method="post" action="<?= url('superadmin/empresas/status') ?>" style="display:inline-flex;gap:4px">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= $e['id'] ?>">
      <select name="status" class="form-control" style="width:auto;padding:.3rem;font-size:.75rem">
        <?php foreach (['ativa','trial','bloqueada','cancelada'] as $s): ?>
          <option value="<?= $s ?>" <?= $e['status']===$s?'selected':'' ?>><?= $s ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn btn-sm btn-primary">OK</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</tbody></table></div></div>
<?php
$content = ob_get_clean();
$title = 'Empresas';
require BASE_PATH . '/views/admin/_layout.php';
