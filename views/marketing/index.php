<?php $title = 'Marketing'; ?>
<div class="page-header">
  <div><h1>Marketing</h1><p>Campanhas WhatsApp, e-mail e SMS</p></div>
  <button class="btn btn-primary" data-modal="modalCamp">Nova campanha</button>
</div>

<div class="grid grid-2">
  <div class="card">
    <div class="card-header"><h3 class="card-title">Campanhas</h3></div>
    <div class="table-wrap"><table>
      <thead><tr><th>Título</th><th>Canal</th><th>Status</th><th>Criada</th></tr></thead>
      <tbody>
      <?php foreach ($campanhas as $c): ?>
        <tr><td><?= e($c['titulo']) ?></td><td><?= e($c['canal']) ?></td><td><?= status_badge($c['status']==='enviada'?'pago':$c['status']) ?></td><td><?= date_br($c['created_at']) ?></td></tr>
      <?php endforeach; ?>
      <?php if (empty($campanhas)): ?><tr><td colspan="4" class="text-muted text-center">Nenhuma campanha</td></tr><?php endif; ?>
      </tbody>
    </table></div>
  </div>
  <div class="card">
    <div class="card-header"><h3 class="card-title">Aniversariantes do mês</h3></div>
    <div class="card-body">
      <ul class="widget-list">
        <?php foreach ($aniversariantes as $a): ?>
          <li>
            <div style="flex:1"><strong><?= e($a['nome']) ?></strong><br><span class="text-xs text-muted"><?= date_br($a['data_nascimento']) ?></span></div>
            <?php if ($a['whatsapp']): ?>
              <a class="btn btn-sm btn-success" target="_blank" href="https://wa.me/55<?= preg_replace('/\D/','',$a['whatsapp']) ?>?text=<?= urlencode('Feliz aniversário, '.$a['nome'].'! 🎉') ?>"><i class="fa-brands fa-whatsapp"></i></a>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
        <?php if (empty($aniversariantes)): ?><li class="text-muted">Nenhum aniversariante</li><?php endif; ?>
      </ul>
    </div>
  </div>
</div>

<div class="modal-overlay" id="modalCamp"><div class="modal">
<div class="modal-header"><h3>Nova campanha</h3><button type="button" data-close-modal class="icon-btn">&times;</button></div>
<form method="post" action="<?= tenant_url('marketing') ?>"><?= csrf_field() ?>
<div class="modal-body">
  <div class="form-group"><label>Título</label><input name="titulo" class="form-control" required></div>
  <div class="form-group"><label>Canal</label>
    <select name="canal" class="form-control"><option value="whatsapp">WhatsApp</option><option value="email">E-mail</option><option value="sms">SMS</option></select>
  </div>
  <div class="form-group"><label>Mensagem</label><textarea name="mensagem" class="form-control" rows="4" required></textarea></div>
</div>
<div class="modal-footer"><button type="button" class="btn btn-ghost" data-close-modal>Cancelar</button><button class="btn btn-primary">Salvar rascunho</button></div>
</form></div></div>
