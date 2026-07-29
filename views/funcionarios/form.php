<?php $title = ($funcionario?'Editar':'Novo').' funcionário'; ?>
<div class="page-header"><h1><?= $title ?></h1><a href="<?= tenant_url('funcionarios') ?>" class="btn btn-outline">Voltar</a></div>
<form method="post" action="<?= tenant_url('funcionarios') ?>" class="card"><div class="card-body">
<?= csrf_field() ?>
<input type="hidden" name="id" value="<?= (int)($funcionario['id']??0) ?>">
<div class="form-row">
  <div class="form-group"><label>Nome *</label><input name="nome" class="form-control" value="<?= e($funcionario['nome']??'') ?>" required></div>
  <div class="form-group"><label>E-mail</label><input type="email" name="email" class="form-control" value="<?= e($funcionario['email']??'') ?>"></div>
  <div class="form-group"><label>Telefone</label><input name="telefone" class="form-control" data-mask="phone" value="<?= e($funcionario['telefone']??'') ?>"></div>
</div>
<div class="form-row">
  <div class="form-group"><label>CPF</label><input name="cpf" class="form-control" value="<?= e($funcionario['cpf']??'') ?>"></div>
  <div class="form-group"><label>Cargo</label><input name="cargo" class="form-control" value="<?= e($funcionario['cargo']??'') ?>"></div>
  <div class="form-group"><label>Tipo / Permissão</label>
    <select name="tipo" class="form-control">
      <?php foreach (['admin','gerente','recepcionista','caixa','profissional','financeiro','estoque','visualizacao'] as $t): ?>
        <option value="<?= $t ?>" <?= ($funcionario['tipo']??'profissional')===$t?'selected':'' ?>><?= ucfirst($t) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
</div>
<div class="form-row">
  <div class="form-group"><label>Admissão</label><input type="date" name="data_admissao" class="form-control" value="<?= e($funcionario['data_admissao']??'') ?>"></div>
  <div class="form-group"><label>Salário</label><input name="salario" class="form-control" value="<?= e($funcionario['salario']??'0') ?>"></div>
  <div class="form-group"><label>Comissão %</label><input name="comissao_percentual" class="form-control" value="<?= e($funcionario['comissao_percentual']??'0') ?>"></div>
</div>
<div class="form-group"><label>Especialidades</label><input name="especialidades" class="form-control" value="<?= e($funcionario['especialidades']??'') ?>"></div>
<div class="form-group"><label>Senha <?= $funcionario?'(deixe vazio para manter)':'(padrão 123456)' ?></label><input type="password" name="senha" class="form-control"></div>
<label><input type="checkbox" name="ativo" value="1" <?= ($funcionario['ativo']??1)?'checked':'' ?>> Ativo</label>
<div class="mt-2"><button class="btn btn-primary" type="submit">Salvar</button></div>
</div></form>
