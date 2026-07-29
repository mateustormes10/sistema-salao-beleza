<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Super Admin — BellezaPro</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body style="background:var(--bg);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:1.5rem">
<div class="card" style="width:min(400px,100%)">
  <div class="card-body">
    <div class="logo mb-2"><span class="logo-mark">✦</span> Super Admin</div>
    <h1 style="font-size:1.4rem;margin-bottom:1rem">Painel da plataforma</h1>
    <?php if ($msg = flash('error')): ?><div class="alert alert-error"><?= e($msg) ?></div><?php endif; ?>
    <form method="post" action="<?= url('superadmin/login') ?>">
      <?= csrf_field() ?>
      <div class="form-group"><label>E-mail</label><input type="email" name="email" class="form-control" required></div>
      <div class="form-group"><label>Senha</label><input type="password" name="senha" class="form-control" required></div>
      <button class="btn btn-primary w-full">Entrar</button>
    </form>
  </div>
</div>
</body>
</html>
