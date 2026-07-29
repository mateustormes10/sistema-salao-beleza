<?php $title = ($cliente ? 'Editar' : 'Novo') . ' cliente'; ?>
<div class="page-header">
  <div><h1><?= $title ?></h1></div>
  <a href="<?= tenant_url('clientes') ?>" class="btn btn-outline">Voltar</a>
</div>

<form method="post" action="<?= tenant_url('clientes') ?>" enctype="multipart/form-data" class="card">
  <div class="card-body">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)($cliente['id'] ?? 0) ?>">
    <div class="form-row">
      <div class="form-group"><label>Nome *</label><input class="form-control" name="nome" value="<?= e($cliente['nome'] ?? '') ?>" required></div>
      <div class="form-group"><label>Foto</label><input type="file" class="form-control" name="foto" accept="image/*"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>CPF</label><input class="form-control" name="cpf" value="<?= e($cliente['cpf'] ?? '') ?>"></div>
      <div class="form-group"><label>RG</label><input class="form-control" name="rg" value="<?= e($cliente['rg'] ?? '') ?>"></div>
      <div class="form-group"><label>Nascimento</label><input type="date" class="form-control" name="data_nascimento" value="<?= e($cliente['data_nascimento'] ?? '') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Telefone</label><input class="form-control" name="telefone" data-mask="phone" value="<?= e($cliente['telefone'] ?? '') ?>"></div>
      <div class="form-group"><label>WhatsApp</label><input class="form-control" name="whatsapp" data-mask="phone" value="<?= e($cliente['whatsapp'] ?? '') ?>"></div>
      <div class="form-group"><label>E-mail</label><input type="email" class="form-control" name="email" value="<?= e($cliente['email'] ?? '') ?>"></div>
      <div class="form-group"><label>Instagram</label><input class="form-control" name="instagram" value="<?= e($cliente['instagram'] ?? '') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>CEP</label><input class="form-control" name="cep" data-cep value="<?= e($cliente['cep'] ?? '') ?>"></div>
      <div class="form-group"><label>Cidade</label><input class="form-control" name="cidade" value="<?= e($cliente['cidade'] ?? '') ?>"></div>
      <div class="form-group"><label>Estado</label><input class="form-control" name="estado" maxlength="2" value="<?= e($cliente['estado'] ?? '') ?>"></div>
    </div>
    <div class="form-group"><label>Endereço</label><input class="form-control" name="endereco" value="<?= e($cliente['endereco'] ?? '') ?>"></div>
    <div class="form-row">
      <div class="form-group"><label>Observações</label><textarea class="form-control" name="observacoes" rows="2"><?= e($cliente['observacoes'] ?? '') ?></textarea></div>
      <div class="form-group"><label>Alergias</label><textarea class="form-control" name="alergias" rows="2"><?= e($cliente['alergias'] ?? '') ?></textarea></div>
      <div class="form-group"><label>Preferências</label><textarea class="form-control" name="preferencias" rows="2"><?= e($cliente['preferencias'] ?? '') ?></textarea></div>
    </div>
    <label class="mb-2"><input type="checkbox" name="ativo" value="1" <?= ($cliente['ativo'] ?? 1) ? 'checked' : '' ?>> Ativo</label>
    <button type="submit" class="btn btn-primary">Salvar cliente</button>
  </div>
</form>
