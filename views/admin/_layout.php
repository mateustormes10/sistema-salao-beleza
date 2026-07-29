<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Super Admin') ?> — BellezaPro</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body>
<nav class="landing-nav">
  <div class="container">
    <a href="<?= url('superadmin') ?>" class="logo"><span class="logo-mark">✦</span> Super Admin</a>
    <div class="nav-actions">
      <a href="<?= url('superadmin') ?>" class="btn btn-ghost btn-sm">Dashboard</a>
      <a href="<?= url('superadmin/empresas') ?>" class="btn btn-ghost btn-sm">Empresas</a>
      <a href="<?= url('superadmin/planos') ?>" class="btn btn-ghost btn-sm">Planos</a>
      <a href="<?= url('superadmin/cupons') ?>" class="btn btn-ghost btn-sm">Cupons</a>
      <a href="<?= url('superadmin/logout') ?>" class="btn btn-outline btn-sm">Sair</a>
    </div>
  </div>
</nav>
<main class="container" style="padding:2rem 0">
  <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
  <?php if ($msg = flash('error')): ?><div class="alert alert-error"><?= e($msg) ?></div><?php endif; ?>
  <?= $content ?>
</main>
</body>
</html>
