<?php $title = 'Estoque'; ?>
<div class="page-header">
  <div><h1>Estoque</h1><p>Entrada, saída, inventário e baixas</p></div>
  <button class="btn btn-primary" data-modal="modalMov"><i class="fa-solid fa-plus"></i> Movimentar</button>
</div>
<div class="grid grid-2">
  <div class="card">
    <div class="card-header"><h3 class="card-title">Produtos</h3></div>
    <div class="table-wrap"><table>
      <thead><tr><th>Produto</th><th>Qtd</th><th>Mín</th></tr></thead>
      <tbody>
      <?php foreach ($produtos as $p): ?>
        <tr>
          <td><?= e($p['nome']) ?></td>
          <td><span class="badge <?= $p['quantidade']<=$p['estoque_minimo']?'badge-danger':'badge-success' ?>"><?= (int)$p['quantidade'] ?></span></td>
          <td><?= (int)$p['estoque_minimo'] ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </div>
  <div class="card">
    <div class="card-header"><h3 class="card-title">Últimas movimentações</h3></div>
    <div class="table-wrap"><table>
      <thead><tr><th>Data</th><th>Produto</th><th>Tipo</th><th>Qtd</th></tr></thead>
      <tbody>
      <?php foreach ($movimentos as $m): ?>
        <tr>
          <td><?= date_br($m['created_at'], true) ?></td>
          <td><?= e($m['produto_nome']) ?></td>
          <td><span class="badge badge-info"><?= e($m['tipo']) ?></span></td>
          <td><?= (int)$m['quantidade'] ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </div>
</div>

<div class="modal-overlay" id="modalMov"><div class="modal">
<div class="modal-header"><h3>Movimentação</h3><button type="button" data-close-modal class="icon-btn">&times;</button></div>
<form method="post" action="<?= tenant_url('estoque') ?>"><?= csrf_field() ?>
<div class="modal-body">
  <div class="form-group"><label>Produto</label>
    <select name="produto_id" class="form-control" required>
      <?php foreach ($produtos as $p): ?><option value="<?= $p['id'] ?>"><?= e($p['nome']) ?> (<?= $p['quantidade'] ?>)</option><?php endforeach; ?>
    </select>
  </div>
  <div class="form-row">
    <div class="form-group"><label>Tipo</label>
      <select name="tipo" class="form-control">
        <option value="entrada">Entrada</option>
        <option value="saida">Saída</option>
        <option value="transferencia">Transferência</option>
        <option value="inventario">Inventário</option>
        <option value="baixa">Baixa</option>
      </select>
    </div>
    <div class="form-group"><label>Quantidade</label><input type="number" name="quantidade" class="form-control" min="1" value="1" required></div>
  </div>
  <div class="form-row">
    <div class="form-group"><label>Lote</label><input name="lote" class="form-control"></div>
    <div class="form-group"><label>Validade</label><input type="date" name="validade" class="form-control"></div>
  </div>
  <div class="form-group"><label>Motivo</label><input name="motivo" class="form-control"></div>
</div>
<div class="modal-footer"><button type="button" class="btn btn-ghost" data-close-modal>Cancelar</button><button class="btn btn-primary">Registrar</button></div>
</form></div></div>
