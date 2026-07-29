<?php
$eyebrow = $empresa['vitrine_eyebrow'] ?? 'Agendamento online';
$tituloAgendar = $empresa['vitrine_titulo_agendar'] ?? 'Agendar horário';
$subAgendar = $empresa['vitrine_subtitulo_agendar'] ?? 'Entre com a rede social ou continue sem criar conta.';
$btnGuest = $empresa['vitrine_btn_guest'] ?? 'Continuar sem login';
$linkCortes = $empresa['vitrine_link_cortes'] ?? 'Ver nossos cortes →';
$footerTexto = $empresa['footer_texto'] ?? 'Cuidando da sua beleza com carinho, técnica e os melhores produtos.';
$mostrarEquipe = (int)($empresa['mostrar_tab_equipe'] ?? 1) === 1;

$ig = trim($empresa['instagram'] ?? '');
if ($ig && !str_starts_with($ig, 'http') && str_starts_with($ig, '@')) {
    $ig = 'https://instagram.com/' . ltrim($ig, '@');
} elseif ($ig && !str_starts_with($ig, 'http')) {
    $ig = 'https://instagram.com/' . ltrim($ig, '/');
}
$fb = trim($empresa['facebook'] ?? '');
$tk = trim($empresa['tiktok'] ?? '');
$wa = preg_replace('/\D/', '', $empresa['whatsapp'] ?: ($empresa['telefone'] ?? ''));

$enderecoParts = array_filter([
    trim(($empresa['rua'] ?? '') . (!empty($empresa['numero']) ? ', ' . $empresa['numero'] : '')),
    $empresa['bairro'] ?? '',
    trim(($empresa['cidade'] ?? '') . (!empty($empresa['estado']) ? ' - ' . $empresa['estado'] : '')),
    $empresa['cep'] ?? '',
    'Brasil',
]);
$enderecoMaps = implode(', ', $enderecoParts);
$enderecoExibicao = trim(($empresa['rua'] ?? '') . (!empty($empresa['numero']) ? ', ' . $empresa['numero'] : '') . (!empty($empresa['cidade']) ? ' — ' . $empresa['cidade'] : '') . (!empty($empresa['estado']) ? '/' . $empresa['estado'] : ''));
$mapsQuery = rawurlencode($enderecoMaps);
$mapsEmbed = $enderecoExibicao !== '' ? 'https://maps.google.com/maps?q=' . $mapsQuery . '&z=16&output=embed' : '';
$mapsLink = $enderecoExibicao !== '' ? 'https://www.google.com/maps/search/?api=1&query=' . $mapsQuery : '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($empresa['nome_fantasia']) ?> — Agende seu horário</title>
<meta name="description" content="<?= e($empresa['slogan'] ?? 'Beleza, cuidado e estilo. Agende online.') ?>">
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
      <button type="button" class="vit-tab active" data-tab="inicio" role="tab"><i class="fa-solid fa-house"></i><span>Início</span></button>
      <button type="button" class="vit-tab" data-tab="cortes" role="tab"><i class="fa-solid fa-scissors"></i><span>Cortes</span></button>
      <button type="button" class="vit-tab" data-tab="servicos" role="tab"><i class="fa-solid fa-list"></i><span>Serviços</span></button>
      <button type="button" class="vit-tab" data-tab="contato" role="tab"><i class="fa-solid fa-phone"></i><span>Contato</span></button>
      <?php if ($mostrarEquipe): ?>
      <a href="<?= url($empresa['slug'].'/equipe') ?>" class="vit-tab vit-tab-link"><i class="fa-solid fa-user-tie"></i><span>Equipe</span></a>
      <?php endif; ?>
    </nav>
  </div>

  <main class="vit-panels">
    <section class="vit-panel active" id="panel-inicio" role="tabpanel">
      <div class="vit-inicio-stack">
        <div class="vit-hero-card" style="--hero-img:url('<?= e($fotos[0]['url']) ?>')">
          <div class="vit-hero-card-inner">
            <p class="vit-eyebrow"><?= e($eyebrow) ?></p>
            <h1><?= e($empresa['nome_fantasia']) ?></h1>
            <p class="vit-lead"><?= e($empresa['slogan'] ?: 'Beleza feita com cuidado. Marque seu horário em poucos toques.') ?></p>
          </div>
        </div>

        <div class="vit-book">
          <h2><?= e($tituloAgendar) ?></h2>
          <p class="vit-book-sub"><?= e($subAgendar) ?></p>
          <div class="vit-book-actions">
            <a href="<?= url($empresa['slug'].'/cliente/oauth/google') ?>" class="vit-action vit-action-google">
              <i class="fa-brands fa-google"></i><span>Continuar com Google</span>
            </a>
            <a href="<?= url($empresa['slug'].'/cliente/oauth/facebook') ?>" class="vit-action vit-action-facebook">
              <i class="fa-brands fa-facebook-f"></i><span>Continuar com Facebook</span>
            </a>
            <a href="<?= url($empresa['slug'].'/agendar') ?>" class="vit-action vit-action-guest">
              <i class="fa-regular fa-comments"></i><span><?= e($btnGuest) ?></span>
            </a>
          </div>
          <button type="button" class="vit-link-tab" data-goto="cortes"><?= e($linkCortes) ?></button>
        </div>

        <?php if (!empty($empresa['sobre'])): ?>
        <div class="vit-about-block">
          <h3>Sobre</h3>
          <p><?= nl2br(e($empresa['sobre'])) ?></p>
        </div>
        <?php endif; ?>
      </div>
    </section>

    <section class="vit-panel" id="panel-cortes" role="tabpanel" hidden>
      <header class="vit-panel-head">
        <h2>Cortes & trabalhos</h2>
        <p>Veja o resultado dos nossos atendimentos</p>
      </header>
      <div class="vit-grid-cortes">
        <?php foreach ($fotos as $i => $f): ?>
          <figure class="vit-corte">
            <img src="<?= e($f['url']) ?>" alt="<?= e($f['titulo'] ?: 'Corte '.($i+1)) ?>" loading="lazy">
            <?php if ($f['titulo']): ?><figcaption><?= e($f['titulo']) ?></figcaption><?php endif; ?>
          </figure>
        <?php endforeach; ?>
      </div>
      <div class="vit-panel-cta">
        <a href="<?= url($empresa['slug'].'/agendar') ?>" class="vit-action vit-action-dark"><?= e($tituloAgendar) ?></a>
      </div>
    </section>

    <section class="vit-panel" id="panel-servicos" role="tabpanel" hidden>
      <header class="vit-panel-head">
        <h2>Serviços</h2>
        <p>Escolha e agende em minutos</p>
      </header>
      <?php if (empty($servicos)): ?>
        <p class="vit-empty">Nenhum serviço cadastrado ainda.</p>
      <?php else: ?>
        <div class="vit-service-list">
          <?php foreach ($servicos as $s): ?>
            <a class="vit-service" href="<?= url($empresa['slug'].'/agendar') ?>">
              <span class="vit-service-dot" style="background:<?= e($s['cor'] ?: 'var(--salon)') ?>"></span>
              <div class="vit-service-info">
                <strong><?= e($s['nome']) ?></strong>
                <small><?= (int)$s['tempo_minutos'] ?> min</small>
              </div>
              <span class="vit-price"><?= money($s['preco']) ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <div class="vit-panel-cta">
        <a href="<?= url($empresa['slug'].'/agendar') ?>" class="vit-action vit-action-dark">Agendar agora</a>
      </div>
    </section>

    <section class="vit-panel" id="panel-contato" role="tabpanel" hidden>
      <header class="vit-panel-head">
        <h2>Contato</h2>
        <p>Fale conosco ou venha nos visitar</p>
      </header>
      <div class="vit-contact-cards">
        <?php if ($empresa['whatsapp'] || $empresa['telefone']): ?>
        <a class="vit-contact-item" href="https://wa.me/55<?= $wa ?>" target="_blank" rel="noopener">
          <i class="fa-brands fa-whatsapp"></i>
          <div><strong>WhatsApp</strong><span><?= e($empresa['whatsapp'] ?: $empresa['telefone']) ?></span></div>
        </a>
        <?php endif; ?>
        <?php if ($empresa['telefone']): ?>
        <a class="vit-contact-item" href="tel:<?= preg_replace('/\D/','',$empresa['telefone']) ?>">
          <i class="fa-solid fa-phone"></i>
          <div><strong>Telefone</strong><span><?= e($empresa['telefone']) ?></span></div>
        </a>
        <?php endif; ?>
        <?php if ($empresa['email']): ?>
        <a class="vit-contact-item" href="mailto:<?= e($empresa['email']) ?>">
          <i class="fa-regular fa-envelope"></i>
          <div><strong>E-mail</strong><span><?= e($empresa['email']) ?></span></div>
        </a>
        <?php endif; ?>
        <?php if ($enderecoExibicao !== ''): ?>
        <div class="vit-contact-item">
          <i class="fa-solid fa-location-dot"></i>
          <div>
            <strong>Endereço</strong>
            <span><?= e($enderecoExibicao) ?></span>
          </div>
        </div>
        <?php endif; ?>
        <div class="vit-contact-item">
          <i class="fa-regular fa-clock"></i>
          <div>
            <strong>Horário</strong>
            <span><?= e(substr($empresa['horario_abertura'] ?? '08:00', 0, 5)) ?> às <?= e(substr($empresa['horario_fechamento'] ?? '20:00', 0, 5)) ?></span>
          </div>
        </div>
      </div>

      <?php if ($mapsEmbed): ?>
      <div class="vit-map-wrap">
        <h3 class="vit-map-title">Como chegar</h3>
        <div class="vit-map">
          <iframe
            title="Mapa — <?= e($empresa['nome_fantasia']) ?>"
            src="<?= e($mapsEmbed) ?>"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            allowfullscreen></iframe>
        </div>
        <a class="vit-map-link" href="<?= e($mapsLink) ?>" target="_blank" rel="noopener">
          <i class="fa-solid fa-diamond-turn-right"></i> Abrir no Google Maps
        </a>
      </div>
      <?php endif; ?>

      <div class="vit-panel-cta">
        <a href="<?= url($empresa['slug'].'/agendar') ?>" class="vit-action vit-action-dark"><?= e($tituloAgendar) ?></a>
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
        <button type="button" class="vit-footer-link" data-goto="inicio">Início</button>
        <button type="button" class="vit-footer-link" data-goto="cortes">Cortes</button>
        <button type="button" class="vit-footer-link" data-goto="servicos">Serviços</button>
        <button type="button" class="vit-footer-link" data-goto="contato">Contato</button>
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

<script>
(function () {
  const tabs = document.querySelectorAll('.vit-tab[data-tab]');
  const panels = document.querySelectorAll('.vit-panel');
  const cleanUrl = location.pathname;

  function go(name) {
    tabs.forEach(t => {
      const on = t.dataset.tab === name;
      t.classList.toggle('active', on);
      t.setAttribute('aria-selected', on ? 'true' : 'false');
    });
    panels.forEach(p => {
      const on = p.id === 'panel-' + name;
      p.classList.toggle('active', on);
      p.hidden = !on;
    });
    window.scrollTo({ top: 0, behavior: 'smooth' });
    if (location.hash || location.href !== location.origin + cleanUrl) {
      history.replaceState(null, '', cleanUrl);
    }
  }

  tabs.forEach(t => t.addEventListener('click', () => go(t.dataset.tab)));
  document.querySelectorAll('[data-goto]').forEach(el => {
    el.addEventListener('click', () => go(el.dataset.goto));
  });

  // Compatibilidade: ?tab=contato ou hash antigo #contato
  const params = new URLSearchParams(location.search);
  const fromQuery = params.get('tab');
  const fromHash = (location.hash || '').replace('#', '');
  const initial = ['inicio','cortes','servicos','contato'].includes(fromQuery)
    ? fromQuery
    : (['inicio','cortes','servicos','contato'].includes(fromHash) ? fromHash : null);

  if (initial) {
    go(initial);
  } else if (location.hash || params.has('tab')) {
    history.replaceState(null, '', cleanUrl);
  }
})();
</script>
</body>
</html>
