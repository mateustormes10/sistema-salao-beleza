<?php $title = $titulo; ?>
<div class="page-header no-print">
  <div><h1><?= e($titulo) ?></h1><p><?= date_br($inicio) ?> até <?= date_br($fim) ?></p></div>
  <div class="flex gap-1">
    <a href="<?= tenant_url('relatorios/gerar?tipo='.$tipo.'&inicio='.$inicio.'&fim='.$fim.'&formato=csv') ?>" class="btn btn-outline">CSV</a>
    <button class="btn btn-primary" onclick="window.print()">Imprimir / PDF</button>
    <a href="<?= tenant_url('relatorios') ?>" class="btn btn-ghost">Voltar</a>
  </div>
</div>
<div class="card"><div class="table-wrap"><table>
<?php if ($dados): ?>
  <thead><tr><?php foreach (array_keys($dados[0]) as $col): ?><th><?= e(ucwords(str_replace('_',' ',$col))) ?></th><?php endforeach; ?></tr></thead>
  <tbody>
  <?php foreach ($dados as $row): ?>
    <tr><?php foreach ($row as $v): ?><td><?= e(is_numeric($v) && str_contains((string)$v,'.') ? money($v) : $v) ?></td><?php endforeach; ?></tr>
  <?php endforeach; ?>
  </tbody>
<?php else: ?>
  <tbody><tr><td class="text-center text-muted">Sem dados no período</td></tr></tbody>
<?php endif; ?>
</table></div></div>
