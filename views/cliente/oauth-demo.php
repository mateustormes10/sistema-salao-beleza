<?php
$vitActive = 'agendar';
$providerLabel = ucfirst($provider);
$providerIcon = $provider === 'facebook' ? 'fa-brands fa-facebook-f' : 'fa-brands fa-google';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($title) ?> — <?= e($empresa['nome_fantasia']) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= asset('css/vitrine.css') ?>">
<style>:root { --salon: <?= e($empresa['cor_principal'] ?? '#1a1a1a') ?>; }</style>
</head>
<body class="vitrine">
<div class="vit-app">
  <?php require BASE_PATH . '/views/salon/partials/nav.php'; ?>

  <main class="vit-panels vit-panels-center">
    <section class="vit-panel active vit-panel-equipe">
      <div class="vit-equipe-center">
        <header class="vit-panel-head vit-panel-head-center">
          <h2>Continuar com <?= e($providerLabel) ?></h2>
          <p>Simulação local — em produção abre o <?= e($providerLabel) ?> real</p>
        </header>

        <div class="vit-equipe-login">
          <?php if ($msg = flash('error')): ?><div class="vit-alert vit-alert-err"><?= e($msg) ?></div><?php endif; ?>

          <form method="post" action="<?= url($empresa['slug'].'/cliente/oauth-demo') ?>" class="vit-equipe-form">
            <?= csrf_field() ?>
            <input type="hidden" name="provider" value="<?= e($provider) ?>">
            <div class="vit-oauth-badge">
              <i class="<?= $providerIcon ?>"></i>
              <span><?= e($providerLabel) ?></span>
            </div>
            <div class="vit-field">
              <label>Nome</label>
              <input name="nome" required placeholder="Seu nome" autocomplete="name">
            </div>
            <div class="vit-field">
              <label>E-mail</label>
              <input type="email" name="email" required placeholder="voce@gmail.com" autocomplete="email">
            </div>
            <button class="vit-action <?= $provider === 'facebook' ? 'vit-action-facebook' : 'vit-action-dark' ?>" type="submit">
              <i class="<?= $providerIcon ?>"></i>
              <span>Entrar com <?= e($providerLabel) ?></span>
            </button>
          </form>
          <p class="vit-equipe-back"><a href="<?= url($empresa['slug']) ?>">← Voltar ao salão</a></p>
        </div>
      </div>
    </section>
  </main>

  <?php require BASE_PATH . '/views/salon/partials/footer.php'; ?>
</div>
</body>
</html>
