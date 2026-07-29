/* BellezaPro App JS */
document.addEventListener('DOMContentLoaded', () => {
  // Sidebar mobile
  const toggle = document.getElementById('sidebarToggle');
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('sidebarOverlay');
  const closeSidebar = () => {
    sidebar?.classList.remove('open');
    overlay?.classList.remove('open');
  };
  toggle?.addEventListener('click', () => {
    sidebar?.classList.toggle('open');
    overlay?.classList.toggle('open');
  });
  overlay?.addEventListener('click', closeSidebar);

  // Landing nav
  document.getElementById('navToggle')?.addEventListener('click', () => {
    document.getElementById('navLinks')?.classList.toggle('open');
  });

  // FAQ
  document.querySelectorAll('.faq-q').forEach(btn => {
    btn.addEventListener('click', () => btn.parentElement.classList.toggle('open'));
  });

  // Modals
  document.querySelectorAll('[data-modal]').forEach(el => {
    el.addEventListener('click', (e) => {
      e.preventDefault();
      const id = el.getAttribute('data-modal');
      document.getElementById(id)?.classList.add('open');
    });
  });
  document.querySelectorAll('[data-close-modal]').forEach(el => {
    el.addEventListener('click', () => {
      el.closest('.modal-overlay')?.classList.remove('open');
    });
  });
  document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', (e) => {
      if (e.target === overlay) overlay.classList.remove('open');
    });
  });

  // Theme toggle
  document.getElementById('themeToggle')?.addEventListener('click', () => {
    const html = document.documentElement;
    const next = html.getAttribute('data-theme') === 'escuro' ? 'claro' : 'escuro';
    html.setAttribute('data-theme', next);
    localStorage.setItem('bp_theme', next);
  });
  const saved = localStorage.getItem('bp_theme');
  if (saved) document.documentElement.setAttribute('data-theme', saved);

  // Auto-hide alerts
  setTimeout(() => {
    document.querySelectorAll('.alert').forEach(a => {
      a.style.opacity = '0';
      a.style.transition = '.4s';
      setTimeout(() => a.remove(), 400);
    });
  }, 4500);

  // Confirm delete
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', (e) => {
      if (!confirm(el.getAttribute('data-confirm') || 'Confirmar?')) {
        e.preventDefault();
      }
    });
  });

  // CEP lookup
  document.querySelectorAll('[data-cep]').forEach(input => {
    input.addEventListener('blur', async () => {
      const cep = input.value.replace(/\D/g, '');
      if (cep.length !== 8) return;
      try {
        const res = await fetch(`https://viacep.com.br/ws/${cep}/json/`);
        const data = await res.json();
        if (data.erro) return;
        const form = input.closest('form');
        form.querySelector('[name="rua"]') && (form.querySelector('[name="rua"]').value = data.logradouro || '');
        form.querySelector('[name="cidade"]') && (form.querySelector('[name="cidade"]').value = data.localidade || '');
        form.querySelector('[name="estado"]') && (form.querySelector('[name="estado"]').value = data.uf || '');
        form.querySelector('[name="bairro"]') && (form.querySelector('[name="bairro"]').value = data.bairro || '');
        form.querySelector('[name="endereco"]') && (form.querySelector('[name="endereco"]').value = data.logradouro || '');
      } catch (_) {}
    });
  });

  // Masks simples
  document.querySelectorAll('[data-mask="phone"]').forEach(el => {
    el.addEventListener('input', () => {
      let v = el.value.replace(/\D/g, '').slice(0, 11);
      if (v.length > 10) v = v.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
      else if (v.length > 6) v = v.replace(/(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
      else if (v.length > 2) v = v.replace(/(\d{2})(\d{0,5})/, '($1) $2');
      el.value = v;
    });
  });
});

function openModal(id) {
  document.getElementById(id)?.classList.add('open');
}
function closeModal(id) {
  document.getElementById(id)?.classList.remove('open');
}
