(() => {
  const root = document.documentElement;

  // ---- Paleta de colores (claro 1, claro 2, oscuro). Se guarda en localStorage ----
  const applyPalette = (p) => {
    root.setAttribute('data-palette', p);
    root.setAttribute('data-bs-theme', p === 'noche' ? 'dark' : 'light');
    try { localStorage.setItem('palette', p); } catch (e) {}
    document.querySelectorAll('.palette-opt').forEach(b => b.classList.toggle('active', b.dataset.palette === p));
    document.dispatchEvent(new CustomEvent('palettechange'));
  };
  document.querySelectorAll('.palette-opt').forEach(b => b.addEventListener('click', () => applyPalette(b.dataset.palette)));
  document.querySelectorAll('.palette-opt').forEach(b => b.classList.toggle('active', b.dataset.palette === root.getAttribute('data-palette')));

  // ---- Menú lateral desplegable ----
  const toggle = document.getElementById('sidebarToggle');
  if (toggle) {
    toggle.addEventListener('click', () => {
      if (window.innerWidth >= 992) {
        const collapsed = root.classList.toggle('sidebar-collapsed');
        try { localStorage.setItem('sidebar', collapsed ? 'collapsed' : 'open'); } catch (e) {}
      } else {
        document.body.classList.toggle('sidebar-open');
      }
    });
    const bd = document.getElementById('backdrop');
    if (bd) bd.addEventListener('click', () => document.body.classList.remove('sidebar-open'));
  }

  // ---- Validación en cliente (Bootstrap) ----
  document.querySelectorAll('.needs-validation').forEach(form => {
    form.addEventListener('submit', ev => {
      if (!form.checkValidity()) { ev.preventDefault(); ev.stopPropagation(); }
      form.classList.add('was-validated');
    });
  });

  // ---- Modal de confirmación de eliminación ----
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
