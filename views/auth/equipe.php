<?php
$mostrarEquipe = (int)($empresa['mostrar_tab_equipe'] ?? 1) === 1;
$base = url($empresa['slug']);
$footerTexto = $empresa['footer_texto'] ?? 'Cuidando da sua beleza com carinho, técnica e os melhores produtos.';

$ig = trim($empresa['instagram'] ?? '');
if ($ig && !str_starts_with($ig, 'http') && str_starts_with($ig, '@')) {
    $ig = 'https://instagram.com/' . ltrim($ig, '@');
} elseif ($ig && !str_starts_with($ig, 'http')) {
    $ig = 'https://instagram.com/' . ltrim($ig, '/');
}
$fb = trim($empresa['facebook'] ?? '');
$tk = trim($empresa['tiktok'] ?? '');
$wa = preg_replace('/\D/', '', $empresa['whatsapp'] ?: ($empresa['telefone'] ?? ''));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Equipe — <?= e($empresa['nome_fantasia']) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= asset('css/vitrine.css') ?>">
<style>:root { --salon: <?= e($empresa['cor_principal'] ?? '#1a1a1a') ?>; }</style>
</head>
<body class="vitrine">

<div class="vit-app">
  <div class="vit-header-bar">
    <header class="vit-top">
      <div class="vit-brand">
        <?php if (!empty($empresa['logo'])): ?>
          <img src="<?= upload_url($empresa['logo']) ?>" alt="">
        <?php else: ?>
          <span class="vit-brand-mark"><?= e(mb_substr($empresa['nome_fantasia'], 0, 1)) ?></span>
        <?php endif; ?>
        <div>
          <strong><?= e($empresa['nome_fantasia']) ?></strong>
          <small><?= e(($empresa['cidade'] ?? '') . (!empty($empresa['estado']) ? ' / ' . $empresa['estado'] : '')) ?></small>
        </div>
      </div>
    </header>

    <nav class="vit-tabs" role="tablist">
      <a href="<?= $base ?>" class="vit-tab vit-tab-link"><i class="fa-solid fa-house"></i><span>Início</span></a>
      <a href="<?= $base ?>?tab=cortes" class="vit-tab vit-tab-link"><i class="fa-solid fa-scissors"></i><span>Cortes</span></a>
      <a href="<?= $base ?>?tab=servicos" class="vit-tab vit-tab-link"><i class="fa-solid fa-list"></i><span>Serviços</span></a>
      <a href="<?= $base ?>?tab=contato" class="vit-tab vit-tab-link"><i class="fa-solid fa-phone"></i><span>Contato</span></a>
      <?php if ($mostrarEquipe): ?>
      <a href="<?= url($empresa['slug'].'/equipe') ?>" class="vit-tab vit-tab-link active" aria-current="page"><i class="fa-solid fa-user-tie"></i><span>Equipe</span></a>
      <?php endif; ?>
    </nav>
  </div>

  <main class="vit-panels vit-panels-center">
    <section class="vit-panel active vit-panel-equipe" id="panel-equipe">
      <div class="vit-equipe-center">
        <header class="vit-panel-head vit-panel-head-center">
          <h2>Equipe</h2>
          <p>Acesso interno da equipe do salão</p>
        </header>

        <div class="vit-equipe-login">
          <?php if ($msg = flash('success')): ?><div class="vit-alert vit-alert-ok"><?= e($msg) ?></div><?php endif; ?>
          <?php if ($msg = flash('error')): ?><div class="vit-alert vit-alert-err"><?= e($msg) ?></div><?php endif; ?>

          <form method="post" action="<?= url($empresa['slug'].'/equipe') ?>" class="vit-equipe-form">
            <?= csrf_field() ?>
            <div class="vit-auth-tabs">
              <label class="vit-auth-tab">
                <input type="radio" name="tipo" value="admin" <?= old('tipo')==='admin'?'checked':'' ?>>
                <span>Admin</span>
              </label>
              <label class="vit-auth-tab">
                <input type="radio" name="tipo" value="funcionario" <?= old('tipo','funcionario')==='funcionario'?'checked':'' ?>>
                <span>Funcionário</span>
              </label>
            </div>
            <div class="vit-field">
              <label>E-mail / Usuário</label>
              <input name="identificador" value="<?= e(old('identificador')) ?>" required autofocus autocomplete="username">
            </div>
            <div class="vit-field">
              <label>Senha</label>
              <input type="password" name="senha" required autocomplete="current-password">
            </div>
            <div class="vit-equipe-actions">
              <a href="<?= url($empresa['slug'].'/recuperar') ?>">Esqueci a senha</a>
            </div>
            <button type="submit" class="vit-action vit-action-dark">Entrar</button>
          </form>
        </div>
      </div>
    </section>
  </main>

  <footer class="vit-site-footer">
    <div class="vit-footer-grid">
      <div class="vit-footer-brand">
        <div class="vit-brand">
          <?php if (!empty($empresa['logo'])): ?>
            <img src="<?= upload_url($empresa['logo']) ?>" alt="">
          <?php else: ?>
            <span class="vit-brand-mark"><?= e(mb_substr($empresa['nome_fantasia'], 0, 1)) ?></span>
          <?php endif; ?>
          <div>
            <strong><?= e($empresa['nome_fantasia']) ?></strong>
            <small>Salão de beleza</small>
          </div>
        </div>
        <p><?= e($footerTexto) ?></p>
        <div class="vit-footer-social">
          <?php if ($ig): ?><a href="<?= e($ig) ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a><?php endif; ?>
          <?php if ($fb): ?><a href="<?= e($fb) ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a><?php endif; ?>
          <?php if ($tk): ?><a href="<?= e($tk) ?>" target="_blank" rel="noopener" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a><?php endif; ?>
          <?php if ($wa): ?><a href="https://wa.me/55<?= $wa ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a><?php endif; ?>
        </div>
      </div>

      <div>
        <h4>Navegação</h4>
        <a class="vit-footer-link" href="<?= $base ?>">Início</a>
        <a class="vit-footer-link" href="<?= $base ?>?tab=cortes">Cortes</a>
        <a class="vit-footer-link" href="<?= $base ?>?tab=servicos">Serviços</a>
        <a class="vit-footer-link" href="<?= $base ?>?tab=contato">Contato</a>
      </div>

      <div>
        <h4>Atendimento</h4>
        <p class="vit-footer-meta">
          <?= e(substr($empresa['horario_abertura'] ?? '08:00', 0, 5)) ?> – <?= e(substr($empresa['horario_fechamento'] ?? '20:00', 0, 5)) ?>
        </p>
        <?php if ($empresa['whatsapp'] || $empresa['telefone']): ?>
          <p class="vit-footer-meta"><?= e($empresa['whatsapp'] ?: $empresa['telefone']) ?></p>
        <?php endif; ?>
        <?php if ($empresa['email']): ?>
          <p class="vit-footer-meta"><?= e($empresa['email']) ?></p>
        <?php endif; ?>
        <a class="vit-footer-cta" href="<?= url($empresa['slug'].'/agendar') ?>">Agendar horário</a>
      </div>

      <div>
        <h4>Endereço</h4>
        <p class="vit-footer-meta">
          <?= e(trim(($empresa['rua'] ?? '').(!empty($empresa['numero']) ? ', '.$empresa['numero'] : ''))) ?: 'Consulte nosso endereço' ?>
          <?php if ($empresa['cidade']): ?><br><?= e($empresa['cidade']) ?><?= $empresa['estado'] ? ' / '.$empresa['estado'] : '' ?><?php endif; ?>
        </p>
      </div>
    </div>
    <div class="vit-footer-bottom">
      <span>© <?= date('Y') ?> <?= e($empresa['nome_fantasia']) ?>. Todos os direitos reservados.</span>
      <span>Beleza · Estilo · Cuidado</span>
    </div>
  </footer>
</div>
</body>
</html>
