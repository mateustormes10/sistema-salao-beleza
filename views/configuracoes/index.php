<?php $title = 'Configurações'; $empresa = $empresa ?? []; ?>
<div class="page-header"><div><h1>Configurações</h1></div></div>

<div class="flex gap-1 mb-2" style="flex-wrap:wrap">
  <?php foreach (['empresa'=>'Empresa','vitrine'=>'Vitrine','usuarios'=>'Usuários','assinatura'=>'Assinatura','auditoria'=>'Auditoria','tema'=>'Tema'] as $k=>$l): ?>
    <a href="?tab=<?= $k ?>" class="btn btn-sm <?= $tab===$k?'btn-primary':'btn-outline' ?>"><?= $l ?></a>
  <?php endforeach; ?>
</div>

<?php if ($tab === 'empresa'): ?>
<form method="post" action="<?= tenant_url('configuracoes/empresa') ?>" class="card"><div class="card-body">
  <?= csrf_field() ?>
  <div class="form-row">
    <div class="form-group"><label>Nome do salão</label><input name="nome_salao" class="form-control" value="<?= e($empresa['nome_salao']) ?>"></div>
    <div class="form-group"><label>Nome fantasia</label><input name="nome_fantasia" class="form-control" value="<?= e($empresa['nome_fantasia']) ?>"></div>
    <div class="form-group"><label>Razão social</label><input name="razao_social" class="form-control" value="<?= e($empresa['razao_social']) ?>"></div>
  </div>
  <div class="form-group"><label>Slogan (vitrine)</label><input name="slogan" class="form-control" value="<?= e($empresa['slogan'] ?? '') ?>" placeholder="Ex: Beleza com personalidade"></div>
  <div class="form-group"><label>Sobre o salão</label><textarea name="sobre" class="form-control" rows="3"><?= e($empresa['sobre'] ?? '') ?></textarea></div>
  <div class="form-row">
    <div class="form-group"><label>Documento</label><input name="documento" class="form-control" value="<?= e($empresa['documento']) ?>"></div>
    <div class="form-group"><label>Telefone</label><input name="telefone" class="form-control" value="<?= e($empresa['telefone']) ?>"></div>
    <div class="form-group"><label>WhatsApp</label><input name="whatsapp" class="form-control" value="<?= e($empresa['whatsapp']) ?>"></div>
    <div class="form-group"><label>E-mail</label><input name="email" class="form-control" value="<?= e($empresa['email']) ?>"></div>
  </div>
  <div class="form-row">
    <div class="form-group"><label>CEP</label><input name="cep" class="form-control" data-cep value="<?= e($empresa['cep']) ?>"></div>
    <div class="form-group"><label>Cidade</label><input name="cidade" class="form-control" value="<?= e($empresa['cidade']) ?>"></div>
    <div class="form-group"><label>Estado</label><input name="estado" class="form-control" value="<?= e($empresa['estado']) ?>"></div>
  </div>
  <div class="form-row">
    <div class="form-group"><label>Rua</label><input name="rua" class="form-control" value="<?= e($empresa['rua']) ?>"></div>
    <div class="form-group"><label>Número</label><input name="numero" class="form-control" value="<?= e($empresa['numero']) ?>"></div>
    <div class="form-group"><label>Complemento</label><input name="complemento" class="form-control" value="<?= e($empresa['complemento']) ?>"></div>
  </div>
  <div class="form-row">
    <div class="form-group"><label>Cor principal</label><input type="color" name="cor_principal" class="form-control" value="<?= e($empresa['cor_principal']) ?>" style="height:42px;padding:4px"></div>
    <div class="form-group"><label>Abertura</label><input type="time" name="horario_abertura" class="form-control" value="<?= e(substr($empresa['horario_abertura']??'08:00',0,5)) ?>"></div>
    <div class="form-group"><label>Fechamento</label><input type="time" name="horario_fechamento" class="form-control" value="<?= e(substr($empresa['horario_fechamento']??'20:00',0,5)) ?>"></div>
    <div class="form-group"><label>Fuso</label><input name="fuso_horario" class="form-control" value="<?= e($empresa['fuso_horario']) ?>"></div>
  </div>
  <button class="btn btn-primary">Salvar</button>
</div></form>

<?php elseif ($tab === 'vitrine'): ?>
<?php
$byOrdem = [];
foreach ($galeria ?? [] as $g) { $byOrdem[(int)$g['ordem']] = $g; }
?>
<div class="card mb-2"><div class="card-body">
  <h3 class="card-title mb-1">Personalizar página pública</h3>
  <p class="text-sm text-muted mb-2">Tudo que o cliente vê em <a href="<?= url($empresa['slug']) ?>" target="_blank"><?= url($empresa['slug']) ?></a> pode ser editado aqui.</p>
</div></div>

<form method="post" action="<?= tenant_url('configuracoes/vitrine') ?>" class="card mb-2">
  <div class="card-body">
    <?= csrf_field() ?>
    <h3 class="card-title mb-2">Textos da página</h3>
    <div class="form-row">
      <div class="form-group"><label>Nome fantasia (já em Empresa)</label><input class="form-control" value="<?= e($empresa['nome_fantasia']) ?>" disabled></div>
      <div class="form-group"><label>Cor do tema</label><input type="color" name="cor_principal" class="form-control" value="<?= e($empresa['cor_principal'] ?? '#1a1a1a') ?>" style="height:42px;padding:4px"></div>
    </div>
    <div class="form-group"><label>Slogan (hero)</label><input name="slogan" class="form-control" value="<?= e($empresa['slogan'] ?? '') ?>"></div>
    <div class="form-group"><label>Texto “Sobre”</label><textarea name="sobre" class="form-control" rows="3"><?= e($empresa['sobre'] ?? '') ?></textarea></div>
    <div class="form-row">
      <div class="form-group"><label>Eyebrow do banner</label><input name="vitrine_eyebrow" class="form-control" value="<?= e($empresa['vitrine_eyebrow'] ?? 'Agendamento online') ?>"></div>
      <div class="form-group"><label>Título do card agendar</label><input name="vitrine_titulo_agendar" class="form-control" value="<?= e($empresa['vitrine_titulo_agendar'] ?? 'Agendar horário') ?>"></div>
    </div>
    <div class="form-group"><label>Subtítulo do card agendar</label><input name="vitrine_subtitulo_agendar" class="form-control" value="<?= e($empresa['vitrine_subtitulo_agendar'] ?? 'Entre com a rede social ou continue sem criar conta.') ?>"></div>
    <div class="form-row">
      <div class="form-group"><label>Texto botão sem login</label><input name="vitrine_btn_guest" class="form-control" value="<?= e($empresa['vitrine_btn_guest'] ?? 'Continuar sem login') ?>"></div>
      <div class="form-group"><label>Link “ver cortes”</label><input name="vitrine_link_cortes" class="form-control" value="<?= e($empresa['vitrine_link_cortes'] ?? 'Ver nossos cortes →') ?>"></div>
    </div>
    <label class="mb-2"><input type="checkbox" name="mostrar_tab_equipe" value="1" <?= ($empresa['mostrar_tab_equipe'] ?? 1) ? 'checked' : '' ?>> Mostrar aba Equipe no menu</label>

    <h3 class="card-title mb-2 mt-3">Contato exibido</h3>
    <div class="form-row">
      <div class="form-group"><label>WhatsApp</label><input name="whatsapp" class="form-control" value="<?= e($empresa['whatsapp'] ?? '') ?>"></div>
      <div class="form-group"><label>Telefone</label><input name="telefone" class="form-control" value="<?= e($empresa['telefone'] ?? '') ?>"></div>
      <div class="form-group"><label>E-mail</label><input name="email" class="form-control" value="<?= e($empresa['email'] ?? '') ?>"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label>Abertura</label><input type="time" name="horario_abertura" class="form-control" value="<?= e(substr($empresa['horario_abertura'] ?? '08:00', 0, 5)) ?>"></div>
      <div class="form-group"><label>Fechamento</label><input type="time" name="horario_fechamento" class="form-control" value="<?= e(substr($empresa['horario_fechamento'] ?? '20:00', 0, 5)) ?>"></div>
    </div>

    <h3 class="card-title mb-2 mt-3">Rodapé</h3>
    <div class="form-group"><label>Texto do rodapé</label><textarea name="footer_texto" class="form-control" rows="2"><?= e($empresa['footer_texto'] ?? '') ?></textarea></div>
    <div class="form-row">
      <div class="form-group"><label>Instagram (URL ou @)</label><input name="instagram" class="form-control" value="<?= e($empresa['instagram'] ?? '') ?>" placeholder="https://instagram.com/seu_salao"></div>
      <div class="form-group"><label>Facebook (URL)</label><input name="facebook" class="form-control" value="<?= e($empresa['facebook'] ?? '') ?>"></div>
      <div class="form-group"><label>TikTok (URL)</label><input name="tiktok" class="form-control" value="<?= e($empresa['tiktok'] ?? '') ?>"></div>
    </div>
    <button class="btn btn-primary" type="submit">Salvar textos e rodapé</button>
  </div>
</form>

<form method="post" action="<?= tenant_url('configuracoes/galeria') ?>" enctype="multipart/form-data" class="card">
  <div class="card-body">
    <?= csrf_field() ?>
    <h3 class="card-title mb-2">Fotos da vitrine (8) — aba Cortes + banner</h3>
    <div class="grid grid-2">
      <?php for ($i = 1; $i <= 8; $i++):
        $g = $byOrdem[$i] ?? null;
      ?>
      <div style="border:1px solid var(--border);border-radius:12px;padding:1rem">
        <strong class="text-sm">Foto <?= $i ?><?= $i===1 ? ' · Banner' : '' ?></strong>
        <?php if ($g): ?>
          <img src="<?= upload_url($g['arquivo']) ?>" alt="" style="width:100%;height:140px;object-fit:cover;border-radius:8px;margin:.75rem 0">
          <label class="text-xs"><input type="checkbox" name="remover_<?= $i ?>" value="1"> Remover foto</label>
        <?php else: ?>
          <div style="height:140px;margin:.75rem 0;border-radius:8px;background:var(--bg);display:grid;place-items:center;color:var(--text-muted);font-size:.8rem">Sem foto</div>
        <?php endif; ?>
        <div class="form-group mb-1"><label class="text-xs">Enviar imagem</label><input type="file" name="foto_<?= $i ?>" class="form-control" accept="image/*"></div>
        <div class="form-group" style="margin:0"><label class="text-xs">Legenda</label><input name="titulo_<?= $i ?>" class="form-control" value="<?= e($g['titulo'] ?? '') ?>" placeholder="Ex: Corte bob"></div>
      </div>
      <?php endfor; ?>
    </div>
    <button class="btn btn-primary mt-2" type="submit">Salvar galeria</button>
  </div>
</form>

<?php elseif ($tab === 'usuarios'): ?>
<div class="grid grid-2">
  <div class="card"><div class="card-header"><h3 class="card-title">Usuários</h3></div>
  <div class="table-wrap"><table>
    <thead><tr><th>Nome</th><th>Tipo</th><th>E-mail</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($usuarios as $u): ?>
      <tr><td><?= e($u['nome']) ?></td><td><?= e($u['tipo']) ?></td><td><?= e($u['email']) ?></td><td><?= $u['ativo']?status_badge('ativa'):status_badge('bloqueada') ?></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table></div></div>
  <div class="card"><div class="card-header"><h3 class="card-title">Novo usuário</h3></div>
  <div class="card-body">
    <form method="post" action="<?= tenant_url('configuracoes/usuario') ?>">
      <?= csrf_field() ?>
      <div class="form-group"><label>Nome</label><input name="nome" class="form-control" required></div>
      <div class="form-group"><label>E-mail</label><input name="email" class="form-control"></div>
      <div class="form-group"><label>Telefone</label><input name="telefone" class="form-control"></div>
      <div class="form-group"><label>Cargo</label><input name="cargo" class="form-control"></div>
      <div class="form-group"><label>Tipo</label>
        <select name="tipo" class="form-control">
          <?php foreach (['admin','gerente','recepcionista','caixa','profissional','financeiro','estoque','visualizacao'] as $t): ?>
            <option value="<?= $t ?>"><?= ucfirst($t) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Senha</label><input type="password" name="senha" class="form-control"></div>
      <label><input type="checkbox" name="ativo" value="1" checked> Ativo</label>
      <div class="mt-2"><button class="btn btn-primary">Salvar usuário</button></div>
    </form>
  </div></div>
</div>

<?php elseif ($tab === 'assinatura'): ?>
<div class="card"><div class="card-body">
  <p>Plano atual: <strong><?= e($empresa['plano_nome'] ?? '—') ?></strong></p>
  <p>Status: <?= status_badge($empresa['status']) ?></p>
  <p>Trial até: <?= date_br($empresa['trial_ate'] ?? null) ?></p>
  <p>Assinatura até: <?= date_br($empresa['assinatura_ate'] ?? null) ?></p>
  <div class="grid grid-3 mt-2">
    <?php foreach ($planos as $p): ?>
      <div class="price-card <?= ($empresa['plano_id']??0)==$p['id']?'featured':'' ?>" style="transform:none">
        <h3><?= e($p['nome']) ?></h3>
        <div class="price-value" style="font-size:1.6rem"><?= money($p['preco']) ?><small>/mês</small></div>
      </div>
    <?php endforeach; ?>
  </div>
</div></div>

<?php elseif ($tab === 'auditoria'): ?>
<div class="card"><div class="table-wrap"><table>
  <thead><tr><th>Quando</th><th>Usuário</th><th>Ação</th><th>Tabela</th><th>IP</th></tr></thead>
  <tbody>
  <?php foreach ($auditoria as $a): ?>
    <tr>
      <td><?= date_br($a['created_at'], true) ?></td>
      <td><?= e($a['usuario_nome'] ?? '-') ?></td>
      <td><?= e($a['acao']) ?></td>
      <td><?= e($a['tabela']) ?> #<?= e($a['registro_id']) ?></td>
      <td><?= e($a['ip']) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div></div>

<?php else: ?>
<div class="card"><div class="card-body">
  <p class="mb-2">Tema claro / escuro — use o botão da lua na barra superior.</p>
  <p class="text-muted">A cor principal da empresa personaliza botões e sidebar automaticamente.</p>
  <p class="mt-2">URL pública (clientes): <code><?= url($empresa['slug']) ?></code></p>
  <p>URL da equipe (oculta): <code><?= url($empresa['slug'].'/equipe') ?></code></p>
  <hr style="border:0;border-top:1px solid var(--border);margin:1rem 0">
  <h3 class="card-title mb-1">Links de agendamento</h3>
  <p class="text-sm text-muted mb-2">O cliente abre a vitrine ou o chat — sem ver login da equipe.</p>
  <p><strong>Vitrine:</strong> <a href="<?= url($empresa['slug']) ?>" target="_blank"><?= url($empresa['slug']) ?></a></p>
  <p><strong>Chat:</strong> <a href="<?= url($empresa['slug'].'/agendar') ?>" target="_blank"><?= url($empresa['slug'].'/agendar') ?></a></p>
  <?php if (!empty($empresa['codigo_agendamento'])): ?>
  <p><strong>Link curto:</strong> <a href="<?= url('b/'.$empresa['codigo_agendamento']) ?>" target="_blank"><?= url('b/'.$empresa['codigo_agendamento']) ?></a></p>
  <?php endif; ?>
</div></div>
<?php endif; ?>
