<?php
/** Nav da vitrine — requer $empresa; opcional $vitActive: inicio|cortes|servicos|contato|equipe|agendar */
$vitActive = $vitActive ?? '';
$mostrarEquipe = (int)($empresa['mostrar_tab_equipe'] ?? 1) === 1;
$base = url($empresa['slug']);
?>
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
      <a href="<?= $base ?>" class="vit-tab vit-tab-link <?= $vitActive === 'inicio' || $vitActive === 'agendar' ? 'active' : '' ?>"><i class="fa-solid fa-house"></i><span>Início</span></a>
      <a href="<?= $base ?>?tab=cortes" class="vit-tab vit-tab-link <?= $vitActive === 'cortes' ? 'active' : '' ?>"><i class="fa-solid fa-scissors"></i><span>Cortes</span></a>
      <a href="<?= $base ?>?tab=servicos" class="vit-tab vit-tab-link <?= $vitActive === 'servicos' ? 'active' : '' ?>"><i class="fa-solid fa-list"></i><span>Serviços</span></a>
      <a href="<?= $base ?>?tab=contato" class="vit-tab vit-tab-link <?= $vitActive === 'contato' ? 'active' : '' ?>"><i class="fa-solid fa-phone"></i><span>Contato</span></a>
      <?php if ($mostrarEquipe): ?>
      <a href="<?= url($empresa['slug'].'/equipe') ?>" class="vit-tab vit-tab-link <?= $vitActive === 'equipe' ? 'active' : '' ?>"<?= $vitActive === 'equipe' ? ' aria-current="page"' : '' ?>><i class="fa-solid fa-user-tie"></i><span>Equipe</span></a>
      <?php endif; ?>
    </nav>
  </div>
