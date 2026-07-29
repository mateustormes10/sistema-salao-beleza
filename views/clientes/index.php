<?php $title = 'Clientes'; ?>
<div class="page-header">
  <div><h1>Clientes</h1><p><?= count($clientes) ?> cadastrados</p></div>
  <a href="<?= tenant_url('clientes/novo') ?>" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Novo cliente</a>
</div>

<div class="card mb-2">
  <div class="card-body">
    <form method="get" class="flex gap-1">
      <input type="search" name="q" class="form-control" placeholder="Buscar por nome, telefone, e-mail, CPF..." value="<?= e($q) ?>">
      <button class="btn btn-primary" type="submit">Buscar</button>
    </form>
  </div>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th></th><th>Nome</th><th>Telefone</th><th>E-mail</th><th>Última visita</th><th>Total gasto</th><th>Pontos</th><th></th></tr>
      </thead>
      <tbody>
        <?php foreach ($clientes as $c): ?>
        <tr>
          <td><img class="avatar avatar-sm" src="<?= avatar_url($c['foto'], $c['nome']) ?>" alt=""></td>
          <td><a href="<?= tenant_url('clientes/'.$c['id']) ?>" class="fw-600"><?= e($c['nome']) ?></a></td>
          <td><?= e($c['telefone'] ?: $c['whatsapp']) ?></td>
          <td><?= e($c['email']) ?></td>
          <td><?= date_br($c['ultima_visita']) ?></td>
          <td><?= money($c['total_gasto']) ?></td>
          <td><span class="badge badge-primary"><?= (int)$c['pontos_fidelidade'] ?></span></td>
          <td>
            <a href="<?= tenant_url('clientes/'.$c['id'].'/editar') ?>" class="btn btn-sm btn-ghost"><i class="fa-solid fa-pen"></i></a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($clientes)): ?><tr><td colspan="8" class="text-center text-muted">Nenhum cliente encontrado</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
