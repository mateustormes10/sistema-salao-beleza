<?php $title = 'Comissões'; ?>
<div class="page-header">
  <div><h1>Comissões</h1></div>
  <form method="get"><input type="month" name="mes" class="form-control" value="<?= e($mes) ?>" onchange="this.form.submit()"></form>
</div>

<div class="grid grid-2 mb-2">
  <div class="card">
    <div class="card-header"><h3 class="card-title">Por funcionário</h3></div>
    <div class="card-body">
      <ul class="widget-list">
        <?php foreach ($porFuncionario as $pf): ?>
          <li><strong><?= e($pf['nome']) ?></strong><span class="badge badge-success"><?= money($pf['total']) ?></span> <span class="text-xs text-muted"><?= $pf['qtd'] ?> serviços</span></li>
        <?php endforeach; ?>
        <?php if (empty($porFuncionario)): ?><li class="text-muted">Sem comissões no mês</li><?php endif; ?>
      </ul>
    </div>
  </div>
</div>

<div class="card"><div class="table-wrap"><table>
<thead><tr><th>Funcionário</th><th>Serviço</th><th>Valor serviço</th><th>%</th><th>Comissão</th><th>Data</th><th>Status</th><th></th></tr></thead>
<tbody>
<?php foreach ($comissoes as $c): ?>
<tr>
  <td><?= e($c['funcionario_nome']) ?></td>
  <td><?= e($c['servico_nome']) ?></td>
  <td><?= money($c['valor_servico']) ?></td>
  <td><?= number_format((float)$c['percentual'],1) ?>%</td>
  <td class="fw-700"><?= money($c['valor_comissao']) ?></td>
  <td><?= date_br($c['data_referencia']) ?></td>
  <td><?= status_badge($c['status']==='paga'?'pago':$c['status']) ?></td>
  <td>
    <?php if ($c['status']==='pendente'): ?>
    <form method="post" action="<?= tenant_url('comissoes/pagar') ?>"><?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= $c['id'] ?>">
      <button class="btn btn-sm btn-success">Pagar</button>
    </form>
    <?php endif; ?>
  </td>
</tr>
<?php endforeach; ?>
</tbody></table></div></div>
