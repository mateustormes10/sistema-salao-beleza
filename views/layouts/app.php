<?php
use App\Core\Auth;
use App\Core\Tenant;
$empresa = Tenant::get();
$user = Auth::user();
$cor = $empresa['cor_principal'] ?? '#6B46C1';
$slug = $empresa['slug'];
$current = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$parts = explode('/', $current);
$section = $parts[2] ?? 'dashboard'; // salao-beleza / slug / section
// Adjust for BASE_URL segments
$path = str_replace(trim(BASE_URL, '/'), '', $current);
$path = trim($path, '/');
$segs = explode('/', $path);
$section = $segs[1] ?? 'dashboard';

$menu = [
  ['dashboard', 'Dashboard', 'fa-chart-pie'],
  ['agenda', 'Agenda', 'fa-calendar-days'],
  ['clientes', 'Clientes', 'fa-users'],
  ['servicos', 'Serviços', 'fa-scissors'],
  ['funcionarios', 'Funcionários', 'fa-user-tie'],
  ['produtos', 'Produtos', 'fa-box'],
  ['estoque', 'Estoque', 'fa-warehouse'],
  ['fornecedores', 'Fornecedores', 'fa-truck'],
  ['financeiro', 'Financeiro', 'fa-wallet'],
  ['caixa', 'Caixa', 'fa-cash-register'],
  ['comissoes', 'Comissões', 'fa-percent'],
  ['relatorios', 'Relatórios', 'fa-file-lines'],
  ['marketing', 'Marketing', 'fa-bullhorn'],
  ['fidelidade', 'Fidelidade', 'fa-gift'],
  ['configuracoes', 'Configurações', 'fa-gear'],
];
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="<?= e($empresa['tema'] ?? 'claro') ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($title ?? 'Dashboard') ?> — <?= e($empresa['nome_fantasia'] ?? APP_NAME) ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
<style>:root { --primary: <?= e($cor) ?>; --primary-dark: <?= e($cor) ?>; --sidebar: <?= e($cor) ?>; }</style>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
</head>
<body>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<div class="app-layout">
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
      <?php if (!empty($empresa['logo'])): ?>
        <img src="<?= upload_url($empresa['logo']) ?>" alt="Logo">
      <?php else: ?>
        <div class="brand-avatar" style="display:grid;place-items:center;font-weight:800"><?= e(mb_substr($empresa['nome_fantasia'],0,1)) ?></div>
      <?php endif; ?>
      <div class="brand-info">
        <h3><?= e($empresa['nome_fantasia']) ?></h3>
        <span><?= e(($empresa['cidade'] ?? '') . ($empresa['estado'] ? ' / ' . $empresa['estado'] : '')) ?></span>
      </div>
    </div>
    <nav class="sidebar-nav">
      <div class="nav-section">Menu</div>
      <?php foreach ($menu as [$key, $label, $icon]): ?>
        <a href="<?= tenant_url($key) ?>" class="<?= $section === $key ? 'active' : '' ?>">
          <i class="fa-solid <?= $icon ?>"></i> <?= $label ?>
        </a>
      <?php endforeach; ?>
    </nav>
  </aside>

  <div class="main-wrap">
    <header class="topbar">
      <button class="icon-btn" id="sidebarToggle" type="button" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
      <div class="topbar-search">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="search" placeholder="Buscar clientes, serviços..." id="globalSearch">
      </div>
      <div class="topbar-right">
        <button class="icon-btn" id="themeToggle" type="button" title="Tema"><i class="fa-solid fa-moon"></i></button>
        <button class="icon-btn" type="button" title="Notificações"><i class="fa-solid fa-bell"></i><span class="dot"></span></button>
        <div class="user-menu">
          <div class="info">
            <strong><?= e($user['nome'] ?? '') ?></strong>
            <span><?= e(ucfirst($user['tipo'] ?? '')) ?></span>
          </div>
          <img class="avatar avatar-sm" src="<?= avatar_url($user['foto'] ?? null, $user['nome'] ?? '') ?>" alt="">
        </div>
        <a href="<?= tenant_url('logout') ?>" class="icon-btn" title="Sair"><i class="fa-solid fa-right-from-bracket"></i></a>
      </div>
    </header>

    <main class="content">
      <?php if ($msg = flash('success')): ?><div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> <?= e($msg) ?></div><?php endif; ?>
      <?php if ($msg = flash('error')): ?><div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= e($msg) ?></div><?php endif; ?>
      <?= $content ?? '' ?>
    </main>
  </div>
</div>

<nav class="mobile-nav">
  <a href="<?= tenant_url('dashboard') ?>" class="<?= $section==='dashboard'?'active':'' ?>"><i class="fa-solid fa-house"></i>Início</a>
  <a href="<?= tenant_url('agenda') ?>" class="<?= $section==='agenda'?'active':'' ?>"><i class="fa-solid fa-calendar"></i>Agenda</a>
  <a href="<?= tenant_url('clientes') ?>" class="<?= $section==='clientes'?'active':'' ?>"><i class="fa-solid fa-users"></i>Clientes</a>
  <a href="<?= tenant_url('financeiro') ?>" class="<?= $section==='financeiro'?'active':'' ?>"><i class="fa-solid fa-wallet"></i>Financeiro</a>
  <a href="<?= tenant_url('configuracoes') ?>" class="<?= $section==='configuracoes'?'active':'' ?>"><i class="fa-solid fa-gear"></i>Mais</a>
</nav>

<script src="<?= asset('js/app.js') ?>"></script>
<?= $scripts ?? '' ?>
</body>
</html>
