<?php $vitActive = 'agendar'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($title) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= asset('css/vitrine.css') ?>">
<link rel="stylesheet" href="<?= asset('css/cliente.css') ?>">
<style>:root{--primary:<?= e($empresa['cor_principal'] ?? '#1a1a1a') ?>;--salon:<?= e($empresa['cor_principal'] ?? '#1a1a1a') ?>}</style>
</head>
<body class="vitrine">
<div class="vit-app">
  <?php require BASE_PATH . '/views/salon/partials/nav.php'; ?>

  <main class="vit-panels">
    <section class="vit-panel active">
      <header class="vit-panel-head">
        <h2>Agendar horário</h2>
        <p>Conversa rápida para marcar seu atendimento</p>
      </header>

      <div class="vit-chat-shell">
        <div class="chat-app vit-chat-app">
          <div class="vit-chat-top">
            <div class="vit-chat-top-info">
              <span class="vit-chat-status"></span>
              <div>
                <strong>Atendimento online</strong>
                <small>
                  <?php if ($cliente && empty($cliente['guest']) && !empty($cliente['nome'])): ?>
                    Olá, <?= e(explode(' ', $cliente['nome'])[0]) ?>
                  <?php else: ?>
                    Sem login · informe seus dados no final
                  <?php endif; ?>
                </small>
              </div>
            </div>
            <div class="vit-chat-top-actions">
              <?php if ($cliente && empty($cliente['guest']) && !empty($cliente['nome'])): ?>
                <a href="<?= url($empresa['slug'].'/cliente/logout') ?>" title="Sair"><i class="fa-solid fa-right-from-bracket"></i></a>
              <?php endif; ?>
            </div>
          </div>

          <main class="chat-messages" id="chatMessages"></main>
          <div class="chat-quick" id="chatQuick"></div>
          <footer class="chat-input-bar" id="chatInputBar" style="display:none">
            <input type="text" id="chatInput" placeholder="Digite aqui..." autocomplete="off">
            <button type="button" id="chatSend" aria-label="Enviar"><i class="fa-solid fa-paper-plane"></i></button>
          </footer>
        </div>
      </div>
    </section>
  </main>

  <?php require BASE_PATH . '/views/salon/partials/footer.php'; ?>
</div>

<script>
const CFG = {
  slug: <?= json_encode($empresa['slug']) ?>,
  csrf: <?= json_encode(\App\Core\Security::csrfToken()) ?>,
  empresa: <?= json_encode($empresa['nome_fantasia']) ?>,
  cliente: <?= json_encode($cliente) ?>,
  servicos: <?= json_encode($servicos) ?>,
  profissionais: <?= json_encode($profissionais) ?>,
  endpoint: <?= json_encode(url($empresa['slug'].'/agendar/enviar')) ?>,
  abertura: <?= json_encode(substr($empresa['horario_abertura'] ?? '08:00', 0, 5)) ?>,
  guest: <?= json_encode(empty($cliente) || !empty($cliente['guest'])) ?>
};

const state = {
  step: 'welcome',
  servico_id: null,
  funcionario_id: null,
  data: null,
  hora: null,
  nome: CFG.cliente?.nome || null,
  telefone: null,
  awaiting: null
};

const messages = document.getElementById('chatMessages');
const quick = document.getElementById('chatQuick');
const inputBar = document.getElementById('chatInputBar');
const input = document.getElementById('chatInput');

function money(v) {
  return 'R$ ' + Number(v).toFixed(2).replace('.', ',');
}

function addBot(html, delay = 0) {
  return new Promise(resolve => {
    setTimeout(() => {
      const typing = document.createElement('div');
      typing.className = 'msg bot typing';
      typing.innerHTML = '<div class="bubble"><span></span><span></span><span></span></div>';
      messages.appendChild(typing);
      messages.scrollTop = messages.scrollHeight;
      setTimeout(() => {
        typing.remove();
        const el = document.createElement('div');
        el.className = 'msg bot';
        el.innerHTML = `<div class="bubble">${html}</div>`;
        messages.appendChild(el);
        messages.scrollTop = messages.scrollHeight;
        resolve();
      }, 450);
    }, delay);
  });
}

function addUser(text) {
  const el = document.createElement('div');
  el.className = 'msg user';
  el.innerHTML = `<div class="bubble">${escapeHtml(text)}</div>`;
  messages.appendChild(el);
  messages.scrollTop = messages.scrollHeight;
}

function escapeHtml(s) {
  return String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

function clearQuick() {
  quick.innerHTML = '';
  inputBar.style.display = 'none';
  state.awaiting = null;
}

function showChips(items) {
  clearQuick();
  items.forEach(item => {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'chip' + (item.primary ? ' primary' : '');
    btn.textContent = item.label;
    btn.addEventListener('click', () => item.onClick());
    quick.appendChild(btn);
  });
}

function askText(placeholder, onSubmit, options = {}) {
  clearQuick();
  inputBar.style.display = 'flex';
  input.placeholder = placeholder;
  input.value = '';
  input.setAttribute('inputmode', options.inputmode || 'text');
  input.setAttribute('autocomplete', options.autocomplete || 'off');
  if (options.phoneMask) {
    input.oninput = () => { input.value = maskPhone(input.value); };
  } else {
    input.oninput = null;
  }
  input.focus();
  state.awaiting = onSubmit;
}

function maskPhone(v) {
  const d = v.replace(/\D/g, '').slice(0, 11);
  if (d.length <= 2) return d.length ? `(${d}` : '';
  if (d.length <= 6) return `(${d.slice(0,2)}) ${d.slice(2)}`;
  if (d.length <= 10) return `(${d.slice(0,2)}) ${d.slice(2,6)}-${d.slice(6)}`;
  return `(${d.slice(0,2)}) ${d.slice(2,7)}-${d.slice(7)}`;
}

function isValidWhatsApp(v) {
  let d = String(v || '').replace(/\D/g, '');
  if (d.length >= 12 && d.startsWith('55')) d = d.slice(2);
  return /^[1-9][1-9]\d{8,9}$/.test(d);
}

async function askWhatsApp() {
  await addBot('Me passa um WhatsApp com DDD para confirmarmos? Ex: (11) 99999-9999');
  askText('(11) 99999-9999', async (tel) => {
    if (!isValidWhatsApp(tel)) {
      addUser(tel);
      await addBot('Esse número não parece válido 😅 Digite só o WhatsApp com DDD, sem letras.');
      askWhatsApp();
      return;
    }
    state.telefone = tel;
    addUser(tel);
    await confirmar();
  }, { phoneMask: true, inputmode: 'tel', autocomplete: 'tel' });
}

async function start() {
  const nome = CFG.cliente?.nome ? CFG.cliente.nome.split(' ')[0] : null;
  await addBot(`Olá${nome ? ', <strong>' + escapeHtml(nome) + '</strong>' : ''}! 👋 Bem-vindo(a) ao <strong>${escapeHtml(CFG.empresa)}</strong>.`);
  await addBot('Vou te ajudar a marcar um horário. Qual serviço você deseja?', 200);
  showServicos();
}

function showServicos() {
  state.step = 'servico';
  showChips(CFG.servicos.map(s => ({
    label: `${s.nome} · ${money(s.preco)}`,
    onClick: () => chooseServico(s)
  })));
}

async function chooseServico(s) {
  state.servico_id = s.id;
  state._servico = s;
  addUser(s.nome);
  clearQuick();
  await addBot(`Perfeito! <strong>${escapeHtml(s.nome)}</strong> — ${money(s.preco)} · ~${s.tempo_minutos} min.`);
  await addBot('Prefere algum profissional?', 150);
  const chips = [{ label: 'Tanto faz', primary: true, onClick: () => chooseProf(null, 'Qualquer profissional') }];
  CFG.profissionais.forEach(p => chips.push({
    label: p.nome,
    onClick: () => chooseProf(p.id, p.nome)
  }));
  showChips(chips);
}

async function chooseProf(id, label) {
  state.funcionario_id = id;
  addUser(label);
  clearQuick();
  await addBot('Em qual dia você gostaria de vir?');
  showDatas();
}

function showDatas() {
  const chips = [];
  for (let i = 0; i < 14; i++) {
    const d = new Date();
    d.setDate(d.getDate() + i);
    if (d.getDay() === 0) continue;
    const iso = d.toISOString().slice(0, 10);
    const label = d.toLocaleDateString('pt-BR', { weekday: 'short', day: '2-digit', month: '2-digit' });
    chips.push({ label, onClick: () => chooseData(iso, label) });
  }
  showChips(chips);
}

async function chooseData(iso, label) {
  state.data = iso;
  addUser(label);
  clearQuick();
  await addBot('Buscando horários disponíveis...');
  const res = await fetch(CFG.endpoint, {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-TOKEN': CFG.csrf },
    body: new URLSearchParams({
      _csrf_token: CFG.csrf,
      step: 'horarios',
      servico_id: state.servico_id,
      funcionario_id: state.funcionario_id || '',
      data: state.data
    })
  }).then(r => r.json());

  if (!res.ok || !res.horarios?.length) {
    await addBot('Não encontrei horários nesse dia. Escolha outra data 😊');
    showDatas();
    return;
  }
  await addBot('Esses horários estão livres. Qual prefere?');
  showChips(res.horarios.map(h => ({
    label: h,
    onClick: () => chooseHora(h)
  })));
}

async function chooseHora(hora) {
  state.hora = hora;
  addUser(hora);
  clearQuick();

  if (CFG.guest || !state.nome) {
    await addBot('Quase lá! Como você se chama?');
    askText('Seu nome', async (nome) => {
      if (nome.length < 2 || /\d{4,}/.test(nome)) {
        addUser(nome);
        await addBot('Por favor, informe um nome válido.');
        chooseHora(state.hora);
        return;
      }
      state.nome = nome;
      addUser(nome);
      await askWhatsApp();
    });
    return;
  }

  if (!state.telefone) {
    await askWhatsApp();
    return;
  }
  await confirmar();
}

async function confirmar() {
  clearQuick();
  await addBot('Confirmando seu agendamento...');
  const res = await fetch(CFG.endpoint, {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-TOKEN': CFG.csrf },
    body: new URLSearchParams({
      _csrf_token: CFG.csrf,
      step: 'confirmar',
      servico_id: state.servico_id,
      funcionario_id: state.funcionario_id || '',
      data: state.data,
      hora: state.hora,
      nome: state.nome || '',
      telefone: state.telefone || '',
      observacoes: ''
    })
  }).then(r => r.json());

  if (!res.ok) {
    await addBot(res.error || 'Não foi possível agendar. Tente novamente.');
    if (res.field === 'telefone') {
      state.telefone = null;
      await askWhatsApp();
      return;
    }
    if (res.field === 'nome') {
      state.nome = null;
      await chooseHora(state.hora);
      return;
    }
    showDatas();
    return;
  }

  const r = res.resumo;
  await addBot(`
    <strong>Agendamento confirmado! ✅</strong><br><br>
    ${escapeHtml(r.servico)}<br>
    ${escapeHtml(r.data)} às ${escapeHtml(r.hora)}<br>
    Valor: ${escapeHtml(r.valor)}<br>
    Nome: ${escapeHtml(r.nome)}<br><br>
    Te esperamos no <strong>${escapeHtml(CFG.empresa)}</strong>!
  `);
  showChips([
    { label: 'Agendar outro horário', primary: true, onClick: () => location.reload() }
  ]);
}

document.getElementById('chatSend').addEventListener('click', submitInput);
input.addEventListener('keydown', e => { if (e.key === 'Enter') submitInput(); });

function submitInput() {
  const val = input.value.trim();
  if (!val || !state.awaiting) return;
  const cb = state.awaiting;
  state.awaiting = null;
  inputBar.style.display = 'none';
  cb(val);
}

start();
</script>
</body>
</html>
