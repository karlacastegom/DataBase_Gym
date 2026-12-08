(() => {
  const form = document.getElementById('dashFilters');
  if (!form || typeof Chart === 'undefined') return;
  const lang = document.documentElement.lang === 'en' ? 'en-US' : 'es-MX';
  const css = v => getComputedStyle(document.documentElement).getPropertyValue(v).trim();
  const palette = () => [1, 2, 3, 4, 5].map(i => css('--chart-' + i));
  let last = null, bar = null, dn = null;

  function render(d) {
    last = d;
    const text = getComputedStyle(document.body).color;
    Chart.defaults.color = text;
    Chart.defaults.borderColor = 'rgba(128,128,128,.2)';
    document.getElementById('kpiSocios').textContent = d.kpis.socios.toLocaleString(lang);
    document.getElementById('kpiActivos').textContent = d.kpis.activos.toLocaleString(lang);
    document.getElementById('kpiIngresos').textContent = new Intl.NumberFormat(lang, { style: 'currency', currency: 'MXN', maximumFractionDigits: 0 }).format(d.kpis.ingresos);
    document.getElementById('kpiPeso').textContent = d.kpis.peso === null ? '—' : d.kpis.peso.toLocaleString(lang, { minimumFractionDigits: 1 });
    const colors = palette();
    if (bar) bar.destroy();
    if (dn) dn.destroy();
    bar = new Chart(document.getElementById('chartBar'), {
      type: 'bar',
      data: { labels: d.bar.labels, datasets: [{ label: d.bar.label, data: d.bar.values, backgroundColor: colors[0], borderRadius: 6 }] },
      options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
    dn = new Chart(document.getElementById('chartDoughnut'), {
      type: 'doughnut',
      data: { labels: d.doughnut.labels, datasets: [{ data: d.doughnut.values, backgroundColor: colors, borderWidth: 0 }] },
      options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });
  }

  async function load() {
    try {
      const r = await fetch('dashboard_datos.php?' + new URLSearchParams(new FormData(form)));
      if (!r.ok) throw new Error('http');
      render(await r.json());
    } catch (e) {
      document.getElementById('dashError').classList.remove('d-none');
    }
  }
  form.addEventListener('change', load);
  form.addEventListener('submit', ev => { ev.preventDefault(); load(); });
  document.getElementById('dashClear').addEventListener('click', () => { form.reset(); load(); });
  document.addEventListener('palettechange', () => last && render(last));
  load();
})();
