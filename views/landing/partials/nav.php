<?php
/** Nav da landing SaaS — opcional $landingActive: home|entrar|criar */
$landingActive = $landingActive ?? 'home';
$home = url();
?>
<nav class="landing-nav">
  <div class="container">
    <a href="<?= $home ?>" class="logo"><span class="logo-mark">✦</span> BellezaPro</a>
    <button class="nav-toggle" id="navToggle" type="button" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
    <ul class="nav-links" id="navLinks">
      <li><a href="<?= $home ?>#inicio">Início</a></li>
      <li><a href="<?= $home ?>#como-funciona">Como funciona</a></li>
      <li><a href="<?= $home ?>#recursos">Recursos</a></li>
      <li><a href="<?= $home ?>#precos">Preços</a></li>
      <li><a href="<?= $home ?>#depoimentos">Depoimentos</a></li>
      <li><a href="<?= $home ?>#faq">FAQ</a></li>
    </ul>
    <div class="nav-actions">
      <a href="<?= url('entrar') ?>" class="btn btn-sm <?= $landingActive === 'entrar' ? 'btn-primary' : 'btn-outline' ?>">Entrar</a>
      <a href="<?= url('criar-empresa') ?>" class="btn btn-sm <?= $landingActive === 'criar' ? 'btn-primary' : ($landingActive === 'entrar' ? 'btn-outline' : 'btn-primary') ?>">Criar Empresa</a>
    </div>
  </div>
</nav>
