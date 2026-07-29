<?php $home = url(); ?>
<footer class="landing-footer" id="contato">
  <div class="container">
    <div class="footer-grid">
      <div>
        <div class="logo" style="color:#fff;margin-bottom:1rem"><span class="logo-mark">✦</span> BellezaPro</div>
        <p style="font-size:.9rem;max-width:280px">O sistema completo para gestão de salões de beleza no modelo SaaS.</p>
        <div class="socials mt-2">
          <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
          <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
        </div>
      </div>
      <div>
        <h4>Links</h4>
        <a href="<?= $home ?>#como-funciona">Como funciona</a>
        <a href="<?= $home ?>#recursos">Recursos</a>
        <a href="<?= $home ?>#planos">Planos</a>
        <a href="<?= $home ?>#faq">FAQ</a>
        <a href="<?= url('criar-empresa') ?>">Criar Empresa</a>
      </div>
      <div>
        <h4>Legal</h4>
        <a href="#">Política de Privacidade</a>
        <a href="#">Termos de Uso</a>
        <a href="#">LGPD</a>
      </div>
      <div>
        <h4>Suporte</h4>
        <a href="mailto:suporte@bellezapro.com">suporte@bellezapro.com</a>
        <a href="tel:+5511999990000">(11) 99999-0000</a>
        <a href="#">WhatsApp</a>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© <?= date('Y') ?> BellezaPro. Todos os direitos reservados.</span>
      <a href="<?= url('superadmin/login') ?>" style="color:#64748B;font-size:.75rem">Admin</a>
    </div>
  </div>
</footer>
