<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Entrar — <?= e(APP_NAME) ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body class="landing-page">
<?php $landingActive = 'entrar'; require BASE_PATH . '/views/landing/partials/nav.php'; ?>

<main class="landing-auth">
  <div class="container landing-auth-wrap">
    <div class="landing-auth-card card">
      <div class="card-body">
        <div class="logo mb-2"><span class="logo-mark">✦</span> BellezaPro</div>
        <h1 class="landing-auth-title">Entrar no sistema</h1>
        <p class="text-muted mb-2">Informe o identificador da sua empresa</p>
        <?php if ($msg = flash('error')): ?><div class="alert alert-error"><?= e($msg) ?></div><?php endif; ?>
        <form method="post" action="<?= url('entrar') ?>">
          <?= csrf_field() ?>
          <div class="form-group">
            <label>Nome da empresa (slug)</label>
            <input class="form-control" name="empresa" placeholder="ex: studio-glamour" required autofocus>
            <small class="text-muted text-xs">Você será redirecionado para a vitrine do salão. Equipe: /sua-empresa/equipe</small>
          </div>
          <button class="btn btn-primary w-full" type="submit">Continuar</button>
        </form>
        <p class="text-center text-sm mt-2">
          <a href="<?= url() ?>">Voltar ao início</a> · <a href="<?= url('criar-empresa') ?>">Criar empresa</a>
        </p>
      </div>
    </div>
  </div>
</main>

<?php require BASE_PATH . '/views/landing/partials/footer.php'; ?>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
