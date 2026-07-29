<?php $title = 'Funcionários'; ?>
<div class="page-header">
  <div><h1>Funcionários</h1></div>
  <a href="<?= tenant_url('funcionarios/novo') ?>" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Novo</a>
</div>
<div class="card"><div class="table-wrap"><table>
<thead><tr><th></th><th>Nome</th><th>Cargo</th><th>Tipo</th><th>Telefone</th><th>Comissão</th><th>Status</th><th></th></tr></thead>
<tbody>
<?php foreach ($funcionarios as $f): ?>
<tr>
  <td><img class="avatar avatar-sm" src="<?= avatar_url($f['foto']??null, $f['nome']) ?>" alt=""></td>
  <td class="fw-600"><?= e($f['nome']) ?></td>
  <td><?= e($f['cargo']) ?></td>
  <td><span class="badge badge-primary"><?= e($f['tipo']) ?></span></td>
  <td><?= e($f['telefone']) ?></td>
  <td><?= number_format((float)$f['comissao_percentual'],1) ?>%</td>
  <td><?= $f['ativo'] ? status_badge('ativa') : status_badge('bloqueada') ?></td>
  <td><a href="<?= tenant_url('funcionarios/'.$f['id'].'/editar') ?>" class="btn btn-sm btn-ghost"><i class="fa-solid fa-pen"></i></a></td>
</tr>
<?php endforeach; ?>
</tbody></table></div></div>
