<?php $title = 'Fornecedores'; ?>
<div class="page-header">
  <div><h1>Fornecedores</h1></div>
  <button class="btn btn-primary" data-modal="modalForn"><i class="fa-solid fa-plus"></i> Novo</button>
</div>
<div class="card"><div class="table-wrap"><table>
<thead><tr><th>Nome</th><th>Documento</th><th>Telefone</th><th>Cidade</th><th>E-mail</th><th></th></tr></thead>
<tbody>
<?php foreach ($fornecedores as $f): ?>
<tr>
  <td class="fw-600"><?= e($f['nome']) ?></td>
  <td><?= e($f['documento']) ?></td>
  <td><?= e($f['telefone']?:$f['whatsapp']) ?></td>
  <td><?= e(($f['cidade']??'').' '.($f['estado']??'')) ?></td>
  <td><?= e($f['email']) ?></td>
  <td>
    <form method="post" action="<?= tenant_url('fornecedores/excluir') ?>" data-confirm="Excluir?" style="display:inline">
      <?= csrf_field() ?><input type="hidden" name="id" value="<?= $f['id'] ?>">
      <button class="btn btn-sm btn-ghost"><i class="fa-solid fa-trash"></i></button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</tbody></table></div></div>

<div class="modal-overlay" id="modalForn"><div class="modal">
<div class="modal-header"><h3>Novo fornecedor</h3><button type="button" data-close-modal class="icon-btn">&times;</button></div>
<form method="post" action="<?= tenant_url('fornecedores') ?>"><?= csrf_field() ?>
<div class="modal-body">
  <div class="form-row">
    <div class="form-group"><label>Nome</label><input name="nome" class="form-control" required></div>
    <div class="form-group"><label>Razão Social</label><input name="razao_social" class="form-control"></div>
  </div>
  <div class="form-row">
    <div class="form-group"><label>CPF/CNPJ</label><input name="documento" class="form-control"></div>
    <div class="form-group"><label>Telefone</label><input name="telefone" class="form-control" data-mask="phone"></div>
    <div class="form-group"><label>WhatsApp</label><input name="whatsapp" class="form-control" data-mask="phone"></div>
  </div>
  <div class="form-row">
    <div class="form-group"><label>E-mail</label><input name="email" class="form-control"></div>
    <div class="form-group"><label>Site</label><input name="site" class="form-control"></div>
    <div class="form-group"><label>Contato</label><input name="contato" class="form-control"></div>
  </div>
  <div class="form-row">
    <div class="form-group"><label>Cidade</label><input name="cidade" class="form-control"></div>
    <div class="form-group"><label>Estado</label><input name="estado" class="form-control" maxlength="2"></div>
  </div>
  <div class="form-group"><label>Endereço</label><input name="endereco" class="form-control"></div>
  <div class="form-group"><label>Observações</label><textarea name="observacoes" class="form-control" rows="2"></textarea></div>
</div>
<div class="modal-footer"><button type="button" class="btn btn-ghost" data-close-modal>Cancelar</button><button class="btn btn-primary">Salvar</button></div>
</form></div></div>
