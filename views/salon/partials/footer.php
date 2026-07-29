<?php
/** Rodapé da vitrine — requer $empresa */
$footerTexto = $empresa['footer_texto'] ?? 'Cuidando da sua beleza com carinho, técnica e os melhores produtos.';
$base = url($empresa['slug']);

$ig = trim($empresa['instagram'] ?? '');
if ($ig && !str_starts_with($ig, 'http') && str_starts_with($ig, '@')) {
    $ig = 'https://instagram.com/' . ltrim($ig, '@');
} elseif ($ig && !str_starts_with($ig, 'http') && $ig !== '') {
    $ig = 'https://instagram.com/' . ltrim($ig, '/');
}
$fb = trim($empresa['facebook'] ?? '');
$tk = trim($empresa['tiktok'] ?? '');
$wa = preg_replace('/\D/', '', $empresa['whatsapp'] ?: ($empresa['telefone'] ?? ''));
?>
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
