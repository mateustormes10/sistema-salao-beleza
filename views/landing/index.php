<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(APP_NAME) ?> — Agenda lotada e gestão completa, sem o cliente baixar app</title>
<meta name="description" content="Agendamento online sem app + gestão completa do salão: agenda, financeiro, estoque e caixa. 14 dias grátis, sem cartão.">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body class="landing-page">
<?php $landingActive = 'home'; require BASE_PATH . '/views/landing/partials/nav.php'; ?>

<section class="hero" id="inicio">
  <div class="container hero-grid">
    <div>
      <p class="hero-eyebrow">Para salões e barbearias</p>
      <h1>Agenda lotada e caixa em ordem — <span>sem o cliente baixar app</span></h1>
      <p>Seu cliente agenda pela página web ou chat em poucos toques. Você cuida do salão com agenda, financeiro, estoque, comissões e muito mais — tudo em um só lugar.</p>
      <div class="hero-cta">
        <a href="<?= url('criar-empresa') ?>" class="btn btn-primary btn-lg">Teste grátis por 14 dias</a>
        <a href="<?= url('studio-glamour/agendar') ?>" class="btn btn-outline btn-lg">Ver como o cliente agenda</a>
      </div>
      <p class="hero-trust"><i class="fa-solid fa-shield-halved"></i> 14 dias · sem cartão de crédito · cancele quando quiser</p>
    </div>
    <div class="hero-visual">
      <div class="hero-mockup">
        <div class="hero-mockup-bar"><span></span><span></span><span></span></div>
        <div class="hero-mockup-body">
          <div class="hero-sidebar-demo"></div>
          <div class="hero-content-demo">
            <div class="demo-kpi"></div>
            <div class="demo-kpi" style="background:linear-gradient(90deg,#D1FAE5,#DBEAFE)"></div>
            <div class="demo-row"></div>
            <div class="demo-row" style="width:80%"></div>
            <div class="demo-row" style="width:90%"></div>
            <div class="demo-row" style="width:70%"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section how-section" id="como-funciona">
  <div class="container">
    <div class="section-header">
      <h2>Como o cliente agenda</h2>
      <p>Sem instalar nada. O link do seu salão vira o secretário virtual — 24h por dia.</p>
    </div>
    <div class="how-grid">
      <article class="how-card">
        <span class="how-step">1</span>
        <h3>Cliente abre o link</h3>
        <p>Entra na página do salão ou no chat de agendamento — pelo WhatsApp Business ou Instagram.</p>
      </article>
      <article class="how-card">
        <span class="how-step">2</span>
        <h3>Escolhe serviço e horário</h3>
        <p>Vê profissionais, serviços e horários livres e confirma em uma conversa rápida.</p>
      </article>
      <article class="how-card">
        <span class="how-step">3</span>
        <h3>Você recebe na agenda</h3>
        <p>O horário entra no painel em tempo real. Sem parar o atendimento para responder mensagem.</p>
      </article>
    </div>
    <div class="how-cta">
      <a href="<?= url('studio-glamour') ?>" class="btn btn-primary btn-lg">Ver demo do Studio Glamour</a>
      <a href="<?= url('studio-glamour/agendar') ?>" class="btn btn-outline btn-lg">Abrir chat de agendamento</a>
    </div>
  </div>
</section>

<section class="section diff-section" id="diferencial">
  <div class="container">
    <div class="section-header">
      <h2>Dois problemas, uma plataforma</h2>
      <p>Agendamento sem atrito para o cliente <strong>e</strong> gestão completa para o dono do salão.</p>
    </div>
    <div class="diff-grid">
      <article class="diff-card">
        <div class="diff-icon"><i class="fa-regular fa-comments"></i></div>
        <h3>Agendamento sem app</h3>
        <p>Vitrine personalizada + chat estilo WhatsApp. Seu cliente marca horário sem baixar nada.</p>
      </article>
      <article class="diff-card">
        <div class="diff-icon"><i class="fa-solid fa-store"></i></div>
        <h3>Gestão completa</h3>
        <p>Agenda, clientes, financeiro, caixa, estoque, comissões e relatórios — isolados por salão.</p>
      </article>
    </div>
  </div>
</section>

<?php
$stats = $stats ?? ['saloes' => 0, 'agendamentos' => 0, 'clientes' => 0];
$showStats = ($stats['saloes'] + $stats['agendamentos'] + $stats['clientes']) > 0;
?>
<?php if ($showStats): ?>
<section class="section stats-section" id="numeros">
  <div class="container">
    <div class="stats-grid">
      <div class="stat-card">
        <strong><?= number_format(max($stats['saloes'], 1), 0, ',', '.') ?>+</strong>
        <span>Salões na plataforma</span>
      </div>
      <div class="stat-card">
        <strong><?= number_format(max($stats['agendamentos'], 1), 0, ',', '.') ?>+</strong>
        <span>Agendamentos realizados</span>
      </div>
      <div class="stat-card">
        <strong><?= number_format(max($stats['clientes'], 1), 0, ',', '.') ?>+</strong>
        <span>Clientes cadastrados</span>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section" id="recursos">
  <div class="container">
    <div class="section-header">
      <h2>Recursos que fazem diferença no dia a dia</h2>
      <p>Menos lista de ícones. Mais o que importa para o seu salão crescer.</p>
    </div>
    <div class="features-grid features-grid-strong">
      <?php
      $features = [
        ['fa-calendar-check', 'Agenda inteligente', 'Horários, profissionais e status em um só lugar.'],
        ['fa-comments', 'Chat de agendamento', 'Cliente marca sozinho, sem baixar aplicativo.'],
        ['fa-wallet', 'Financeiro e caixa', 'Contas, fluxo do dia e visão clara do faturamento.'],
        ['fa-boxes-stacked', 'Estoque e produtos', 'Controle o que entra e sai sem planilha.'],
        ['fa-percent', 'Comissões', 'Calcule a parte de cada profissional com transparência.'],
        ['fa-chart-line', 'Relatórios', 'Decisões baseadas em números, não em achismo.'],
        ['fa-users', 'Clientes e fidelidade', 'Histórico, aniversários e relacionamento no automático.'],
        ['fa-palette', 'Vitrine do salão', 'Página pública com cortes, serviços, mapa e identidade.'],
      ];
      foreach ($features as [$icon, $label, $desc]): ?>
        <div class="feature-card feature-card-text">
          <div class="feature-icon"><i class="fa-solid <?= $icon ?>"></i></div>
          <h3><?= $label ?></h3>
          <p><?= $desc ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" id="clientes" style="background:var(--primary-soft)">
  <div class="container">
    <div class="section-header">
      <h2>Salões que já estão na plataforma</h2>
      <p>Do pequeno ao multiunidade — cada um com sua URL e dados isolados.</p>
    </div>
    <div class="clients-grid">
      <?php if (empty($clientes)): ?>
        <?php foreach ([['Studio Glamour','São Paulo / SP'],['Barber King','Rio de Janeiro / RJ'],['Espaço Bella','Belo Horizonte / MG'],['Hair & Co','Curitiba / PR']] as $c): ?>
          <div class="client-card">
            <div class="avatar avatar-lg" style="margin:0 auto;background:var(--primary);color:#fff;font-weight:700"><?= $c[0][0] ?></div>
            <h3 class="mt-1"><?= $c[0] ?></h3>
            <p class="text-sm text-muted"><?= $c[1] ?></p>
            <div class="stars">★★★★★</div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <?php foreach ($clientes as $c): ?>
          <div class="client-card">
            <?php if ($c['logo']): ?><img class="avatar avatar-lg" style="margin:0 auto" src="<?= upload_url($c['logo']) ?>" alt="">
            <?php else: ?><div class="avatar avatar-lg" style="margin:0 auto;background:var(--primary);color:#fff;font-weight:700"><?= e(mb_substr($c['nome_fantasia']?:$c['nome_salao'],0,1)) ?></div><?php endif; ?>
            <h3 class="mt-1"><?= e($c['nome_fantasia'] ?: $c['nome_salao']) ?></h3>
            <p class="text-sm text-muted"><?= e($c['cidade']) ?><?= $c['estado'] ? ' / '.$c['estado'] : '' ?></p>
            <div class="stars"><?= str_repeat('★', (int)round($c['avaliacao'] ?? 5)) ?></div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section" id="planos">
  <div class="container">
    <div class="section-header" id="precos">
      <h2>Planos e preços</h2>
      <p>Escolha o plano ideal. 14 dias grátis · sem cartão.</p>
    </div>
    <div class="pricing-grid">
      <?php foreach ($planos as $p):
        $featured = !empty($p['destaque']);
      ?>
      <div class="price-card <?= $featured ? 'featured' : '' ?>">
        <h3><?= e($p['nome']) ?></h3>
        <p class="text-sm text-muted"><?= e($p['descricao']) ?></p>
        <div class="price-value mt-2"><?= money($p['preco']) ?><small>/mês</small></div>
        <ul class="price-list">
          <li><?= $p['limite_clientes'] < 0 ? 'Clientes ilimitados' : $p['limite_clientes'].' clientes' ?></li>
          <li><?= $p['limite_funcionarios'] < 0 ? 'Funcionários ilimitados' : $p['limite_funcionarios'].' funcionários' ?></li>
          <li><?= $p['limite_agendamentos'] < 0 ? 'Agendamentos ilimitados' : $p['limite_agendamentos'].' agendamentos/mês' ?></li>
          <li><?= $p['limite_armazenamento_mb'] ?> MB de armazenamento</li>
          <li>Suporte por e-mail<?= $featured || $p['codigo']==='premium' ? ' e WhatsApp' : '' ?></li>
          <?php if ($p['codigo']==='premium'): ?><li>Backup em nuvem + prioridade</li><?php endif; ?>
        </ul>
        <a href="<?= url('criar-empresa?plano='.$p['codigo']) ?>" class="btn <?= $featured ? 'btn-primary' : 'btn-outline' ?> w-full">Começar agora</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
$fallbackDeps = [
  ['Amanda Silva', 'Studio Glamour', 'São Paulo / SP', 'Depois que o cliente passou a agendar pelo link, parei de interromper o atendimento para responder WhatsApp. Agenda e financeiro finalmente no mesmo lugar.'],
  ['Carlos Mendes', 'Barber King', 'Rio de Janeiro / RJ', 'O chat de agendamento é rápido e os clientes amam não precisar baixar app. No painel eu vejo caixa, comissão e estoque sem planilha.'],
  ['Juliana Costa', 'Espaço Bella', 'Belo Horizonte / MG', 'A vitrine personalizada e o mapa no contato passam profissionalismo. Em 14 dias de teste já organizei a equipe toda.'],
  ['Rafael Souza', 'Garagem do Corte', 'Porto Alegre / RS', 'Simples de usar no celular. O cliente escolhe horário sozinho e eu só confirmo na agenda — voltou a paz no salão.'],
];
$deps = !empty($depoimentos) ? $depoimentos : [];
?>
<section class="section" id="depoimentos" style="background:#fff">
  <div class="container">
    <div class="section-header">
      <h2>Depoimentos</h2>
      <p>O que donos de salão e barbearias estão dizendo.</p>
    </div>
    <div class="testimonials-grid">
      <?php if ($deps): ?>
        <?php foreach ($deps as $d): ?>
        <div class="testimonial-card">
          <div class="stars" style="color:#F59E0B"><?= str_repeat('★', (int)$d['avaliacao']) ?></div>
          <p class="quote">"<?= e($d['texto']) ?>"</p>
          <strong><?= e($d['nome']) ?></strong>
          <p class="text-sm text-muted"><?= e($d['empresa']) ?> · <?= e($d['cidade']) ?></p>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <?php foreach ($fallbackDeps as $d): ?>
        <div class="testimonial-card">
          <div class="stars" style="color:#F59E0B">★★★★★</div>
          <p class="quote">"<?= e($d[3]) ?>"</p>
          <strong><?= e($d[0]) ?></strong>
          <p class="text-sm text-muted"><?= e($d[1]) ?> · <?= e($d[2]) ?></p>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section" id="faq">
  <div class="container" style="max-width:720px">
    <div class="section-header"><h2>Perguntas frequentes</h2></div>
    <?php foreach ($faq as $f): ?>
    <div class="faq-item">
      <button class="faq-q" type="button"><?= e($f['pergunta']) ?> <i class="fa-solid fa-chevron-down"></i></button>
      <div class="faq-a"><?= e($f['resposta']) ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="section cta-final">
  <div class="container cta-final-inner">
    <h2>Pronto para testar no seu salão?</h2>
    <p>14 dias grátis · sem cartão · configure a vitrine e comece a receber agendamentos.</p>
    <div class="hero-cta" style="justify-content:center">
      <a href="<?= url('criar-empresa') ?>" class="btn btn-primary btn-lg">Criar minha empresa</a>
      <a href="<?= url('studio-glamour/agendar') ?>" class="btn btn-outline btn-lg">Ver demo ao vivo</a>
    </div>
  </div>
</section>

<?php require BASE_PATH . '/views/landing/partials/footer.php'; ?>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
