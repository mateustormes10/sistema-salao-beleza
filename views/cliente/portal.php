<?php $vitActive = 'agendar'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($title) ?></title>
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
      <div class="vit-equipe-center" style="max-width:440px">
        <header class="vit-panel-head vit-panel-head-center">
          <h2>Agendar horário</h2>
          <p>Entre com a rede social ou continue sem criar conta.</p>
        </header>

        <div class="vit-book" style="margin:0">
          <?php if ($msg = flash('error')): ?><div class="vit-alert vit-alert-err"><?= e($msg) ?></div><?php endif; ?>
          <?php if ($msg = flash('success')): ?><div class="vit-alert vit-alert-ok"><?= e($msg) ?></div><?php endif; ?>

          <div class="vit-book-actions">
            <a href="<?= url($empresa['slug'].'/cliente/oauth/google') ?>" class="vit-action vit-action-google">
              <i class="fa-brands fa-google"></i><span>Continuar com Google</span>
            </a>
            <a href="<?= url($empresa['slug'].'/cliente/oauth/facebook') ?>" class="vit-action vit-action-facebook">
              <i class="fa-brands fa-facebook-f"></i><span>Continuar com Facebook</span>
            </a>
            <form method="post" action="<?= url($empresa['slug'].'/cliente/convidado') ?>" style="margin:0">
              <?= csrf_field() ?>
              <button type="submit" class="vit-action vit-action-guest" style="width:100%">
                <i class="fa-regular fa-comments"></i><span>Continuar sem login</span>
              </button>
            </form>
          </div>
          <a class="vit-link-tab" href="<?= url($empresa['slug']) ?>?tab=cortes" style="display:block;text-align:center;margin-top:1rem">Ver nossos cortes →</a>
        </div>
      </div>
    </section>
  </main>

  <?php require BASE_PATH . '/views/salon/partials/footer.php'; ?>
</div>
</body>
</html>
