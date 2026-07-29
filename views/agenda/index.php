<?php $title = 'Agenda'; ?>
<div class="page-header">
  <div><h1>Agenda Inteligente</h1><p>Gerencie horários, status e lembretes</p></div>
  <button class="btn btn-primary" data-modal="modalAgendamento"><i class="fa-solid fa-plus"></i> Novo horário</button>
</div>

<div class="agenda-toolbar">
  <div class="view-tabs">
    <a href="?view=diario&data=<?= e($data) ?>" class="<?= $view==='diario'?'active':'' ?>">Diário</a>
    <a href="?view=semanal&data=<?= e($data) ?>" class="<?= $view==='semanal'?'active':'' ?>">Semanal</a>
    <a href="?view=mensal&data=<?= e($data) ?>" class="<?= $view==='mensal'?'active':'' ?>">Mensal</a>
    <a href="?view=timeline&data=<?= e($data) ?>" class="<?= $view==='timeline'?'active':'' ?>">Timeline</a>
  </div>
  <form method="get" class="flex gap-1 items-center">
    <input type="hidden" name="view" value="<?= e($view) ?>">
    <input type="date" name="data" class="form-control" value="<?= e($data) ?>" style="width:auto" onchange="this.form.submit()">
  </form>
</div>

<div class="card">
  <div class="card-body">
    <?php if ($view === 'timeline' || $view === 'diario'): ?>
      <div class="agenda-hours">
        <?php
        $porHora = [];
        foreach ($agendamentos as $a) {
          $h = date('H:00', strtotime($a['data_hora']));
          $porHora[$h][] = $a;
        }
        $abertura = (int)substr($empresa['horario_abertura'] ?? '08:00', 0, 2);
        $fechamento = (int)substr($empresa['horario_fechamento'] ?? '20:00', 0, 2);
        for ($h = $abertura; $h <= $fechamento; $h++):
          $key = sprintf('%02d:00', $h);
        ?>
        <div class="hour-row">
          <div class="hour-label"><?= $key ?></div>
          <div>
            <?php foreach ($porHora[$key] ?? [] as $a): ?>
            <div class="agenda-slot" style="border-color:<?= e($a['cor'] ?: ($a['servico_cor'] ?? '#6B46C1')) ?>;background:<?= e($a['cor'] ?: ($a['servico_cor'] ?? '#6B46C1')) ?>18">
              <div class="flex justify-between items-center">
                <div>
                  <strong><?= date('H:i', strtotime($a['data_hora'])) ?> — <?= e($a['cliente_nome'] ?? 'Cliente') ?></strong>
                  <div class="text-sm text-muted"><?= e($a['servico_nome'] ?? '') ?> · <?= e($a['funcionario_nome'] ?? '') ?> · <?= money($a['valor']) ?></div>
                </div>
                <div class="flex gap-1 items-center">
                  <?= status_badge($a['status']) ?>
                  <form method="post" action="<?= tenant_url('agenda/status') ?>" style="display:inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= $a['id'] ?>">
                    <select name="status" class="form-control" style="width:auto;padding:.3rem;font-size:.75rem" onchange="this.form.submit()">
                      <?php foreach (['agendado','confirmado','em_atendimento','finalizado','cancelado','faltou','remarcado'] as $st): ?>
                        <option value="<?= $st ?>" <?= $a['status']===$st?'selected':'' ?>><?= ucfirst(str_replace('_',' ',$st)) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </form>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endfor; ?>
      </div>
    <?php else: ?>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Data/Hora</th><th>Cliente</th><th>Serviço</th><th>Profissional</th><th>Valor</th><th>Status</th></tr></thead>
          <tbody>
          <?php foreach ($agendamentos as $a): ?>
            <tr>
              <td><?= date_br($a['data_hora'], true) ?></td>
              <td><?= e($a['cliente_nome'] ?? '-') ?></td>
              <td><?= e($a['servico_nome'] ?? '-') ?></td>
              <td><?= e($a['funcionario_nome'] ?? '-') ?></td>
              <td><?= money($a['valor']) ?></td>
              <td><?= status_badge($a['status']) ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($agendamentos)): ?><tr><td colspan="6" class="text-center text-muted">Nenhum agendamento no período</td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<div class="modal-overlay" id="modalAgendamento">
  <div class="modal">
    <div class="modal-header"><h3>Novo agendamento</h3><button type="button" data-close-modal class="icon-btn">&times;</button></div>
    <form method="post" action="<?= tenant_url('agenda') ?>">
      <?= csrf_field() ?>
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group"><label>Data</label><input type="date" name="data" class="form-control" value="<?= e($data) ?>" required></div>
          <div class="form-group"><label>Hora</label><input type="time" name="hora" class="form-control" value="09:00" required></div>
        </div>
        <div class="form-group">
          <label>Cliente</label>
          <select name="cliente_id" class="form-control" required>
            <option value="">Selecione...</option>
            <?php foreach ($clientes as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['nome']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Serviço</label>
            <select name="servico_id" class="form-control" id="selServico">
              <option value="">Selecione...</option>
              <?php foreach ($servicos as $s): ?><option value="<?= $s['id'] ?>" data-preco="<?= $s['preco'] ?>" data-tempo="<?= $s['tempo_minutos'] ?>"><?= e($s['nome']) ?> — <?= money($s['preco']) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Profissional</label>
            <select name="funcionario_id" class="form-control">
              <option value="">Selecione...</option>
              <?php foreach ($funcionarios as $f): ?><option value="<?= $f['id'] ?>"><?= e($f['nome']) ?></option><?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group"><label>Valor</label><input name="valor" id="inpValor" class="form-control" value="0"></div>
          <div class="form-group"><label>Tempo (min)</label><input type="number" name="tempo_estimado" id="inpTempo" class="form-control" value="60"></div>
          <div class="form-group"><label>Status</label>
            <select name="status" class="form-control">
              <option value="agendado">Agendado</option>
              <option value="confirmado">Confirmado</option>
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group"><label>Cor</label><input type="color" name="cor" class="form-control" value="#6B46C1" style="height:42px;padding:4px"></div>
          <div class="form-group"><label>Repetir</label>
            <select name="repetir" class="form-control">
              <option value="nao">Não</option>
              <option value="diario">Diário</option>
              <option value="semanal">Semanal</option>
              <option value="quinzenal">Quinzenal</option>
              <option value="mensal">Mensal</option>
            </select>
          </div>
          <div class="form-group"><label>Vezes</label><input type="number" name="repetir_vezes" class="form-control" value="4" min="1" max="12"></div>
        </div>
        <div class="form-group"><label>Observações</label><textarea name="observacoes" class="form-control" rows="2"></textarea></div>
        <div class="flex gap-2">
          <label><input type="checkbox" name="lembrete_whatsapp" value="1"> WhatsApp</label>
          <label><input type="checkbox" name="lembrete_email" value="1"> E-mail</label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" data-close-modal>Cancelar</button>
        <button type="submit" class="btn btn-primary">Salvar</button>
      </div>
    </form>
  </div>
</div>
<script>
document.getElementById('selServico')?.addEventListener('change', function() {
  const opt = this.selectedOptions[0];
  if (!opt) return;
  document.getElementById('inpValor').value = opt.dataset.preco || 0;
  document.getElementById('inpTempo').value = opt.dataset.tempo || 60;
});
</script>
