<?php $title = 'Produtos'; ?>
<div class="page-header">
  <div><h1>Produtos</h1></div>
  <button class="btn btn-primary" data-modal="modalProduto"><i class="fa-solid fa-plus"></i> Novo</button>
</div>
<form method="get" class="card mb-2"><div class="card-body flex gap-1">
  <input name="q" class="form-control" placeholder="Buscar..." value="<?= e($q) ?>">
  <button class="btn btn-primary">Buscar</button>
</div></form>
<div class="card"><div class="table-wrap"><table>
<thead><tr><th>Nome</th><th>Código</th><th>Marca</th><th>Estoque</th><th>Compra</th><th>Venda</th><th>Lucro</th><th></th></tr></thead>
<tbody>
<?php foreach ($produtos as $p):
  $lucro = (float)$p['preco_venda'] - (float)$p['preco_compra'];
  $baixo = (int)$p['quantidade'] <= (int)$p['estoque_minimo'];
?>
<tr>
  <td class="fw-600"><?= e($p['nome']) ?></td>
  <td><?= e($p['codigo']) ?></td>
  <td><?= e($p['marca']) ?></td>
  <td><span class="badge <?= $baixo?'badge-danger':'badge-success' ?>"><?= (int)$p['quantidade'] ?></span></td>
  <td><?= money($p['preco_compra']) ?></td>
  <td><?= money($p['preco_venda']) ?></td>
  <td><?= money($lucro) ?></td>
  <td>
    <form method="post" action="<?= tenant_url('produtos/excluir') ?>" data-confirm="Excluir?" style="display:inline">
      <?= csrf_field() ?><input type="hidden" name="id" value="<?= $p['id'] ?>">
      <button class="btn btn-sm btn-ghost"><i class="fa-solid fa-trash"></i></button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</tbody></table></div></div>

<div class="modal-overlay" id="modalProduto"><div class="modal">
<div class="modal-header"><h3>Novo produto</h3><button type="button" data-close-modal class="icon-btn">&times;</button></div>
<form method="post" action="<?= tenant_url('produtos') ?>"><?= csrf_field() ?>
<div class="modal-body">
  <div class="form-group"><label>Nome</label><input name="nome" class="form-control" required></div>
  <div class="form-row">
    <div class="form-group"><label>Código</label><input name="codigo" class="form-control"></div>
    <div class="form-group"><label>Cód. barras</label><input name="codigo_barras" class="form-control"></div>
    <div class="form-group"><label>Marca</label><input name="marca" class="form-control"></div>
  </div>
  <div class="form-row">
    <div class="form-group"><label>Preço compra</label><input name="preco_compra" class="form-control" value="0"></div>
    <div class="form-group"><label>Preço venda</label><input name="preco_venda" class="form-control" value="0"></div>
    <div class="form-group"><label>Qtd</label><input type="number" name="quantidade" class="form-control" value="0"></div>
    <div class="form-group"><label>Estoque mín.</label><input type="number" name="estoque_minimo" class="form-control" value="5"></div>
  </div>
  <div class="form-group"><label>Fornecedor</label>
    <select name="fornecedor_id" class="form-control"><option value="">—</option>
    <?php foreach ($fornecedores as $f): ?><option value="<?= $f['id'] ?>"><?= e($f['nome']) ?></option><?php endforeach; ?>
    </select>
  </div>
  <label><input type="checkbox" name="ativo" value="1" checked> Ativo</label>
</div>
<div class="modal-footer"><button type="button" class="btn btn-ghost" data-close-modal>Cancelar</button><button class="btn btn-primary">Salvar</button></div>
</form></div></div>
