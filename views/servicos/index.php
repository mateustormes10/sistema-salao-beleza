<?php $title = 'Serviços'; ?>
<div class="page-header">
  <div><h1>Serviços</h1></div>
  <button class="btn btn-primary" data-modal="modalServico"><i class="fa-solid fa-plus"></i> Novo</button>
</div>
<div class="card"><div class="table-wrap"><table>
<thead><tr><th>Cor</th><th>Nome</th><th>Tempo</th><th>Preço</th><th>Status</th><th></th></tr></thead>
<tbody>
<?php foreach ($servicos as $s): ?>
<tr>
  <td><span style="display:inline-block;width:16px;height:16px;border-radius:4px;background:<?= e($s['cor']) ?>"></span></td>
  <td class="fw-600"><?= e($s['nome']) ?></td>
  <td><?= (int)$s['tempo_minutos'] ?> min</td>
  <td><?= money($s['preco']) ?></td>
  <td><?= $s['ativo'] ? status_badge('ativa') : status_badge('cancelado') ?></td>
  <td>
    <form method="post" action="<?= tenant_url('servicos/excluir') ?>" style="display:inline" data-confirm="Excluir serviço?">
      <?= csrf_field() ?><input type="hidden" name="id" value="<?= $s['id'] ?>">
      <button class="btn btn-sm btn-ghost" type="submit"><i class="fa-solid fa-trash"></i></button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</tbody></table></div></div>

<div class="modal-overlay" id="modalServico">
<div class="modal"><div class="modal-header"><h3>Novo serviço</h3><button type="button" data-close-modal class="icon-btn">&times;</button></div>
<form method="post" action="<?= tenant_url('servicos') ?>">
<?= csrf_field() ?>
<div class="modal-body">
  <div class="form-group"><label>Nome</label><input name="nome" class="form-control" required></div>
  <div class="form-row">
    <div class="form-group"><label>Tempo (min)</label><input type="number" name="tempo_minutos" class="form-control" value="60"></div>
    <div class="form-group"><label>Preço</label><input name="preco" class="form-control" value="0"></div>
    <div class="form-group"><label>Cor</label><input type="color" name="cor" class="form-control" value="#6B46C1" style="height:42px;padding:4px"></div>
  </div>
  <div class="form-group"><label>Descrição</label><textarea name="descricao" class="form-control" rows="2"></textarea></div>
  <label><input type="checkbox" name="ativo" value="1" checked> Ativo</label>
</div>
<div class="modal-footer"><button type="button" class="btn btn-ghost" data-close-modal>Cancelar</button><button class="btn btn-primary" type="submit">Salvar</button></div>
</form></div></div>
