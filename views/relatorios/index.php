<?php $title = 'Relatórios'; ?>
<div class="page-header"><div><h1>Relatórios</h1><p>Exporte em HTML, CSV ou imprima</p></div></div>

<div class="features-grid">
<?php
$tipos = [
  'clientes'=>'Clientes','financeiro'=>'Financeiro','agenda'=>'Agenda','comissoes'=>'Comissões',
  'estoque'=>'Estoque','aniversariantes'=>'Aniversariantes','ranking_servicos'=>'Ranking serviços','ranking_funcionarios'=>'Ranking funcionários'
];
foreach ($tipos as $k=>$l): ?>
  <a href="<?= tenant_url('relatorios/gerar?tipo='.$k) ?>" class="feature-card" style="text-decoration:none;color:inherit">
    <div class="feature-icon"><i class="fa-solid fa-file-lines"></i></div>
    <h3><?= $l ?></h3>
  </a>
<?php endforeach; ?>
</div>

<div class="card mt-3"><div class="card-body">
  <h3 class="mb-2">Gerar com período</h3>
  <form method="get" action="<?= tenant_url('relatorios/gerar') ?>" class="form-row">
    <div class="form-group"><label>Tipo</label>
      <select name="tipo" class="form-control"><?php foreach ($tipos as $k=>$l): ?><option value="<?= $k ?>"><?= $l ?></option><?php endforeach; ?></select>
    </div>
    <div class="form-group"><label>Início</label><input type="date" name="inicio" class="form-control" value="<?= date('Y-m-01') ?>"></div>
    <div class="form-group"><label>Fim</label><input type="date" name="fim" class="form-control" value="<?= date('Y-m-d') ?>"></div>
    <div class="form-group"><label>Formato</label>
      <select name="formato" class="form-control"><option value="html">HTML / Impressão</option><option value="csv">CSV / Excel</option></select>
    </div>
    <div class="form-group" style="display:flex;align-items:flex-end"><button class="btn btn-primary w-full">Gerar</button></div>
  </form>
</div></div>
