document.addEventListener('DOMContentLoaded', () => {

  /* ---------- Menú móvil ---------- */
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('.nav');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(open));
      document.body.classList.toggle('qv-locked', open);
    });
    nav.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
      nav.classList.remove('is-open');
      toggle.setAttribute('aria-expanded', 'false');
      document.body.classList.remove('qv-locked');
    }));
  }

  /* ---------- Animación al hacer scroll (reveal) ---------- */
  const revealEls = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && revealEls.length) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -60px 0px' });
    revealEls.forEach(el => io.observe(el));
  } else {
    revealEls.forEach(el => el.classList.add('is-visible'));
  }

  /* ---------- Simulador de financiación ---------- */
  document.querySelectorAll('[data-finance]').forEach(x => x.addEventListener('input', calc));
  function calc() {
    const p = +document.querySelector('[name=precio]')?.value || 0;
    const d = +document.querySelector('[name=entrega]')?.value || 0;
    const q = +document.querySelector('[name=cuotas]')?.value || 1;
    const r = (+document.querySelector('[name=tasa]')?.value || 0) / 100 / 12;
    const cap = Math.max(0, p - d);
    const cuota = r ? cap * (r * Math.pow(1 + r, q)) / (Math.pow(1 + r, q) - 1) : cap / q;
    const fmt = (n) => new Intl.NumberFormat('es-UY', { style: 'currency', currency: 'USD', maximumFractionDigits: 0 }).format(n);
    const cEl = document.querySelector('#cuotaResultado');
    if (cEl) cEl.textContent = fmt(cuota);
    const mEl = document.querySelector('#montoResultado');
    if (mEl) mEl.textContent = fmt(cap);
  }
  calc();

  /* ---------- Galería de la ficha ---------- */
  document.querySelectorAll('.thumbs img').forEach(thumb => {
    thumb.addEventListener('click', () => {
      const main = document.querySelector('#mainImage');
      if (!main) return;
      main.style.opacity = '0';
      setTimeout(() => { main.src = thumb.dataset.src; main.style.opacity = '1'; }, 140);
      document.querySelectorAll('.thumbs img').forEach(t => t.classList.remove('active'));
      thumb.classList.add('active');
    });
  });

  /* ---------- Ventana emergente "Vista rápida" ---------- */
  const overlay = document.querySelector('#qvOverlay');
  if (overlay) {
    const modal = overlay.querySelector('.qv-modal');
    const closeBtn = overlay.querySelector('.qv-close');
    let lastFocused = null;

    function estadoClass(estado) {
      const e = (estado || '').toLowerCase();
      if (e === 'disponible') return 'disponible';
      if (e === 'vendido') return 'vendido';
      if (e === 'reservado') return 'reservado';
      return '';
    }

    function openQuickView(v) {
      overlay.querySelector('#qvImage').src = v.imagen || '';
      overlay.querySelector('#qvImage').alt = v.titulo || '';
      const badge = overlay.querySelector('#qvBadge');
      badge.textContent = v.destacado ? 'DESTACADO' : (v.estado || '');
      badge.style.background = v.destacado ? 'linear-gradient(120deg,#d8b25c,#a67e2c)' : '';
      badge.style.color = v.destacado ? '#241a04' : '';
      badge.className = 'qv-badge' + (v.destacado ? '' : ' status-badge ' + estadoClass(v.estado));
      overlay.querySelector('#qvBrand').textContent = v.marca || '';
      overlay.querySelector('#qvTitle').textContent = v.titulo || '';
      overlay.querySelector('#qvPrice').textContent = v.precio || '';
      overlay.querySelector('#qvDesc').textContent = v.descripcion || '';

      const specs = [
        ['Año', v.anio], ['Kilómetros', v.km], ['Combustible', v.combustible],
        ['Transmisión', v.transmision], ['Tracción', v.traccion], ['Carrocería', v.carroceria],
        ['Puertas', v.puertas], ['Pasajeros', v.pasajeros], ['Color', v.color], ['Potencia', v.potencia]
      ];
      overlay.querySelector('#qvSpecs').innerHTML = specs
        .map(([label, val]) => `<div><span>${label}</span><b>${val ?? '—'}</b></div>`).join('');

      const equipWrap = overlay.querySelector('#qvEquip');
      equipWrap.innerHTML = (v.equipamiento || []).slice(0, 8).map(nombre => `<span>${nombre}</span>`).join('');

      overlay.querySelector('#qvWhatsapp').href = v.whatsapp || '#';
      overlay.querySelector('#qvLink').href = v.link || '#';

      lastFocused = document.activeElement;
      overlay.classList.add('is-open');
      overlay.setAttribute('aria-hidden', 'false');
      document.body.classList.add('qv-locked');
      closeBtn.focus();
    }

    function closeQuickView() {
      overlay.classList.remove('is-open');
      overlay.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('qv-locked');
      if (lastFocused) lastFocused.focus();
    }

    document.querySelectorAll('.quick-view-btn').forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        try {
          const data = JSON.parse(btn.dataset.vehicle);
          openQuickView(data);
        } catch (err) { /* datos inválidos: se ignora silenciosamente */ }
      });
    });

    closeBtn.addEventListener('click', closeQuickView);
    overlay.addEventListener('click', (e) => { if (e.target === overlay) closeQuickView(); });
    modal.addEventListener('click', (e) => e.stopPropagation());
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && overlay.classList.contains('is-open')) closeQuickView(); });
  }
});
