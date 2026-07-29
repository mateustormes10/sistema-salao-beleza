<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Login') ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
<style>:root{--primary:<?= e($empresa['cor_principal'] ?? '#6B46C1') ?>}</style>
</head>
<body>
<div class="auth-page">
  <div class="auth-visual">
    <div style="position:relative;z-index:1">
      <div class="logo" style="color:#fff;margin-bottom:2rem"><span class="logo-mark" style="background:rgba(255,255,255,.2)">✦</span> BellezaPro</div>
      <h2 style="font-size:2rem;font-weight:800;margin-bottom:1rem"><?= e($empresa['nome_fantasia']) ?></h2>
      <p style="opacity:.85;max-width:360px">Acesso da equipe do salão. Clientes agendam pelo link público, sem cadastro.</p>
    </div>
  </div>
  <div class="auth-form-wrap">
    <div class="auth-box">
      <h1>Área da equipe</h1>
      <p class="text-muted mb-2">Administradores e funcionários</p>

      <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
      <?php if ($msg = flash('error')): ?><div class="alert alert-error"><?= e($msg) ?></div><?php endif; ?>

      <form method="post" action="<?= url($empresa['slug'].'/login') ?>">
        <?= csrf_field() ?>
        <div class="auth-tabs">
          <label><input type="radio" name="tipo" value="admin" <?= old('tipo')==='admin'?'checked':'' ?>> Admin</label>
          <label><input type="radio" name="tipo" value="funcionario" <?= old('tipo','funcionario')==='funcionario'?'checked':'' ?>> Funcionário</label>
        </div>
        <div class="form-group">
          <label>E-mail / Telefone / Usuário</label>
          <input class="form-control" name="identificador" value="<?= old('identificador') ?>" required autofocus>
        </div>
        <div class="form-group">
          <label>Senha</label>
          <input type="password" class="form-control" name="senha" required>
        </div>
        <div class="flex justify-between items-center mb-2">
          <a href="<?= url($empresa['slug'].'/recuperar') ?>" class="text-sm">Esqueci a senha</a>
        </div>
        <button type="submit" class="btn btn-primary btn-lg w-full">Entrar</button>
      </form>

      <div class="card mt-3" style="background:var(--primary-soft);border:0">
        <div class="card-body" style="padding:1rem">
          <p class="text-sm fw-600 mb-1">Cliente quer agendar?</p>
          <p class="text-xs text-muted mb-2">Sem cadastro — Google, Facebook ou chat direto.</p>
          <a href="<?= url($empresa['slug'].'/cliente') ?>" class="btn btn-primary btn-sm w-full">Abrir portal do cliente</a>
          <a href="<?= url($empresa['slug'].'/agendar') ?>" class="btn btn-outline btn-sm w-full mt-1">Ir ao chat de agendamento</a>
        </div>
      </div>

      <p class="text-center text-sm text-muted mt-3">
        <a href="<?= url() ?>">Voltar ao início</a>
      </p>
    </div>
  </div>
</div>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
