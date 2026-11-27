(() => {
  const root = document.documentElement;
  const icon = document.getElementById('themeIcon');
  const sync = () => {
    const dark = root.getAttribute('data-bs-theme') === 'dark';
    if (icon) icon.className = dark ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
  };
  sync();

  // Selector de tema (se guarda en localStorage y se aplica en todas las páginas)
  const toggle = document.getElementById('themeToggle');
  if (toggle) toggle.addEventListener('click', () => {
    const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-bs-theme', next);
    try { localStorage.setItem('theme', next); } catch (e) {}
    sync();
  });

  // Validación en cliente con Bootstrap
  document.querySelectorAll('.needs-validation').forEach(form => {
    form.addEventListener('submit', ev => {
      if (!form.checkValidity()) { ev.preventDefault(); ev.stopPropagation(); }
      form.classList.add('was-validated');
    });
  });

  // Modal de confirmación de eliminación
  const modal = document.getElementById('deleteModal');
  if (modal) {
    modal.addEventListener('show.bs.modal', ev => {
      const btn = ev.relatedTarget;
      const form = modal.querySelector('form');
      form.action = btn.dataset.action;
      modal.querySelector('.modal-msg').textContent = btn.dataset.msg;
      form.querySelectorAll('.dyn').forEach(n => n.remove());
      const fields = JSON.parse(btn.dataset.fields || '{}');
      Object.entries(fields).forEach(([k, v]) => {
        const i = document.createElement('input');
        i.type = 'hidden'; i.name = k; i.value = v; i.className = 'dyn';
        form.appendChild(i);
      });
    });
  }
})();
