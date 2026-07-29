<?php $title = $cliente['nome']; ?>
<div class="page-header">
  <div class="flex items-center gap-2">
    <img class="avatar avatar-lg" src="<?= avatar_url($cliente['foto'], $cliente['nome']) ?>" alt="">
    <div>
      <h1><?= e($cliente['nome']) ?></h1>
      <p><?= e($cliente['telefone'] ?: $cliente['whatsapp']) ?> · <?= e($cliente['email']) ?></p>
    </div>
  </div>
  <a href="<?= tenant_url('clientes/'.$cliente['id'].'/editar') ?>" class="btn btn-outline">Editar</a>
</div>

<div class="flex gap-1 mb-2" style="flex-wrap:wrap">
  <?php foreach (['dados'=>'Dados','historico'=>'Histórico','anexos'=>'Anexos'] as $k=>$l): ?>
    <a href="?tab=<?= $k ?>" class="btn btn-sm <?= $tab===$k?'btn-primary':'btn-outline' ?>"><?= $l ?></a>
  <?php endforeach; ?>
</div>

<?php if ($tab === 'dados'): ?>
<div class="grid grid-3">
  <div class="card"><div class="card-body"><div class="text-muted text-sm">Total gasto</div><div class="fw-700" style="font-size:1.3rem"><?= money($cliente['total_gasto']) ?></div></div></div>
  <div class="card"><div class="card-body"><div class="text-muted text-sm">Pontos fidelidade</div><div class="fw-700" style="font-size:1.3rem"><?= (int)$cliente['pontos_fidelidade'] ?></div></div></div>
  <div class="card"><div class="card-body"><div class="text-muted text-sm">Última visita</div><div class="fw-700" style="font-size:1.3rem"><?= date_br($cliente['ultima_visita']) ?></div></div></div>
</div>
<div class="card mt-2"><div class="card-body">
  <div class="grid grid-2">
    <div><strong>CPF:</strong> <?= e($cliente['cpf'] ?: '-') ?></div>
    <div><strong>Nascimento:</strong> <?= date_br($cliente['data_nascimento']) ?></div>
    <div><strong>Instagram:</strong> <?= e($cliente['instagram'] ?: '-') ?></div>
    <div><strong>Cidade:</strong> <?= e(($cliente['cidade']??'').' '.($cliente['estado']??'')) ?></div>
    <div><strong>Alergias:</strong> <?= e($cliente['alergias'] ?: '-') ?></div>
    <div><strong>Preferências:</strong> <?= e($cliente['preferencias'] ?: '-') ?></div>
  </div>
  <?php if ($cliente['observacoes']): ?><p class="mt-2"><strong>Obs:</strong> <?= e($cliente['observacoes']) ?></p><?php endif; ?>
</div></div>
<?php elseif ($tab === 'historico'): ?>
<div class="card"><div class="table-wrap"><table>
  <thead><tr><th>Data</th><th>Serviço</th><th>Profissional</th><th>Valor</th><th>Status</th></tr></thead>
  <tbody>
  <?php foreach ($historico as $h): ?>
    <tr>
      <td><?= date_br($h['data_hora'], true) ?></td>
      <td><?= e($h['servico_nome']) ?></td>
      <td><?= e($h['funcionario_nome']) ?></td>
      <td><?= money($h['valor']) ?></td>
      <td><?= status_badge($h['status']) ?></td>
    </tr>
  <?php endforeach; ?>
  <?php if (empty($historico)): ?><tr><td colspan="5" class="text-center text-muted">Sem histórico</td></tr><?php endif; ?>
  </tbody>
</table></div></div>
<?php else: ?>
<div class="card"><div class="card-body">
  <?php if (empty($anexos)): ?><p class="text-muted">Nenhum anexo.</p>
  <?php else: foreach ($anexos as $a): ?>
    <div class="flex justify-between items-center mb-2">
      <span><?= e($a['nome_original'] ?: $a['arquivo']) ?> <span class="badge badge-muted"><?= e($a['tipo']) ?></span></span>
      <a href="<?= upload_url($a['arquivo']) ?>" target="_blank" class="btn btn-sm btn-outline">Ver</a>
    </div>
  <?php endforeach; endif; ?>
</div></div>
<?php endif; ?>
