<?php
$adminNav = true;
ob_start();
?>
<div class="page-header">
  <div><h1>Super Admin</h1><p>Visão geral da plataforma BellezaPro</p></div>
  <a href="<?= url('superadmin/logout') ?>" class="btn btn-outline">Sair</a>
</div>

<div class="kpi-grid">
  <div class="kpi-card purple"><div class="kpi-label">Empresas</div><div class="kpi-value"><?= (int)$stats['empresas'] ?></div></div>
  <div class="kpi-card green"><div class="kpi-label">Ativas / Trial</div><div class="kpi-value"><?= (int)$stats['ativas'] ?></div></div>
  <div class="kpi-card pink"><div class="kpi-label">Bloqueadas</div><div class="kpi-value"><?= (int)$stats['bloqueadas'] ?></div></div>
  <div class="kpi-card blue"><div class="kpi-label">Usuários</div><div class="kpi-value"><?= (int)$stats['usuarios'] ?></div></div>
</div>

<div class="kpi-grid" style="grid-template-columns:repeat(3,1fr)">
  <div class="kpi-card green"><div class="kpi-label">MRR estimado</div><div class="kpi-value" style="font-size:1.3rem"><?= money($stats['mrr']) ?></div></div>
  <div class="kpi-card purple"><div class="kpi-label">ARR estimado</div><div class="kpi-value" style="font-size:1.3rem"><?= money($stats['arr']) ?></div></div>
  <div class="kpi-card blue"><div class="kpi-label">Tickets abertos</div><div class="kpi-value"><?= (int)$stats['tickets'] ?></div></div>
</div>

<div class="flex gap-1 mb-2">
  <a href="<?= url('superadmin/empresas') ?>" class="btn btn-outline">Empresas</a>
  <a href="<?= url('superadmin/planos') ?>" class="btn btn-outline">Planos</a>
  <a href="<?= url('superadmin/cupons') ?>" class="btn btn-outline">Cupons</a>
</div>

<div class="grid grid-2">
  <div class="card">
    <div class="card-header"><h3 class="card-title">Últimas empresas</h3></div>
    <div class="table-wrap"><table>
      <thead><tr><th>Nome</th><th>Slug</th><th>Plano</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach ($empresas as $e): ?>
        <tr>
          <td><?= e($e['nome_fantasia']?:$e['nome_salao']) ?></td>
          <td><a href="<?= url($e['slug']) ?>" target="_blank"><?= e($e['slug']) ?></a></td>
          <td><?= e($e['plano_nome']) ?></td>
          <td><?= status_badge($e['status']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </div>
  <div class="card">
    <div class="card-header"><h3 class="card-title">Notificar todas</h3></div>
    <div class="card-body">
      <form method="post" action="<?= url('superadmin/notificar') ?>">
        <?= csrf_field() ?>
        <div class="form-group"><label>Título</label><input name="titulo" class="form-control" required></div>
        <div class="form-group"><label>Mensagem</label><textarea name="mensagem" class="form-control" rows="3" required></textarea></div>
        <button class="btn btn-primary">Enviar</button>
      </form>
    </div>
  </div>
</div>
<?php
$content = ob_get_clean();
$title = 'Super Admin';
require BASE_PATH . '/views/admin/_layout.php';
