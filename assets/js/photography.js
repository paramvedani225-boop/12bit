/* Photography portfolio: category filter, asymmetric grid, Swiper lightbox.
   The first grid is rendered by photography.php; this only re-renders on filter change. */
(function () {
  const D = window.DATA, App = window.App;
  const grid = document.querySelector('.pgrid');
  const filters = document.querySelector('.filters');
  const countEl = document.querySelector('.filters-count b');
  const bar = document.querySelector('.filters-bar');
  const ratio = { wide: 'media--3x2', tall: 'media--4x5', square: 'media--1x1' };
  // Editorial layout — must match photo_layout() in includes/bootstrap.php
  const LPAIRS = {
    'wide-wide': [6, 6, 'media--3x2', 'media--3x2'], 'wide-tall': [8, 4, 'media--8x5', 'media--4x5'], 'tall-wide': [4, 8, 'media--4x5', 'media--8x5'],
    'wide-square': [7, 5, 'media--7x5', 'media--1x1'], 'square-wide': [5, 7, 'media--1x1', 'media--7x5'],
    'tall-square': [6, 6, 'media--4x5', 'media--4x5'], 'square-tall': [6, 6, 'media--4x5', 'media--4x5']
  };
  function photoLayout(shapes) {
    const out = [];
    for (let i = 0, row = 0; i < shapes.length; row++) {
      const s = shapes[i], next = shapes[i + 1];
      if (s === 'wide' && (row % 3 === 0 || next === undefined)) { out.push({ span: 12, ratio: 'media--21x9', feature: true, solo: false }); i++; continue; }
      if (next === undefined) { out.push({ span: 6, ratio: ratio[s], feature: false, solo: true }); break; }
      const [a, b, ra, rb] = LPAIRS[s + '-' + next] || [6, 6, ratio[s], ratio[next]];
      out.push({ span: a, ratio: ra, feature: false, solo: false }, { span: b, ratio: rb, feature: false, solo: false });
      i += 2;
    }
    return out;
  }
  const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const byCat = cat => (cat === 'All' ? D.photos : D.photos.filter(p => p.cat === cat));

  const active = filters.querySelector('.filter-btn.active');
  let list = byCat(active ? active.dataset.cat : 'All');

  function render(cat) {
    list = byCat(cat);
    const L = photoLayout(list.map(p => p.shape));
    filters.querySelectorAll('.filter-btn').forEach(b => b.classList.toggle('active', b.dataset.cat === cat));
    document.querySelectorAll('.ph-intro__item').forEach(el => { el.hidden = el.dataset.cat !== cat; });
    grid.innerHTML = list.map((p, i) => `
      <figure class="pcard hover-zoom span-${L[i].span}${L[i].feature ? ' pcard--feature' : ''}${L[i].solo ? ' pcard--solo' : ''} m-0" data-index="${i}" data-cursor="view" tabindex="0" role="button" aria-label="Open ${esc(p.title)}">
        <div class="frame"><div class="media ${L[i].ratio} ${App.wmClass(p, true)}" data-reveal="clip"><img src="${esc(p.src)}" alt="${esc(p.title)} — ${esc(p.cat)} photography" loading="lazy"${p.pos ? ` style="object-position:${esc(p.pos)}"` : ''}></div><span class="pcard__view">View</span></div>
        <figcaption class="pcard__cap"><span class="pcard__n">${String(i + 1).padStart(2, '0')}</span><div><h3>${esc(p.title)}</h3><p>${esc(p.desc)}</p></div><span class="label">${esc(p.cat)}</span></figcaption>
      </figure>`).join('');
    if (countEl) countEl.textContent = String(list.length).padStart(2, '0');
    App.reveal(grid);
    ScrollTrigger.refresh();
  }

  filters.addEventListener('click', e => {
    const b = e.target.closest('.filter-btn');
    if (!b) return;
    e.preventDefault();
    if (b.classList.contains('active')) return;
    history.replaceState(null, '', b.getAttribute('href'));
    // if the bar is stuck, bring the top of the grid back into view
    // (measure the section, not the bar: a stuck bar always reports top 0)
    const top = bar.parentElement.getBoundingClientRect().top + window.scrollY;
    if (window.scrollY > top + 10) App.lenis ? App.lenis.scrollTo(top, { duration: .8 }) : window.scrollTo({ top, behavior: 'smooth' });
    gsap.to([grid, '.ph-intro'], { autoAlpha: 0, y: 20, duration: .35, ease: 'power2.in', onComplete: () => {
      render(b.dataset.cat);
      gsap.to([grid, '.ph-intro'], { autoAlpha: 1, y: 0, duration: .6, ease: 'expo.out' });
    } });
  });

  /* ---------- Lightbox ---------- */
  const lb = document.querySelector('.lightbox');
  const wrap = lb.querySelector('.swiper-wrapper');
  let swiper = null;
  function open(index) {
    wrap.innerHTML = list.map(p => `
      <div class="swiper-slide">
        <div class="lb-media ${App.wmClass(p)}"><img src="${esc(p.src)}" alt="${esc(p.title)}"></div>
        <div class="lb-cap"><span class="label">${esc(p.cat)}</span><h3 class="display-s mt-2">${esc(p.title)}</h3><p class="muted m-0">${esc(p.desc)}</p></div>
      </div>`).join('');
    if (swiper) swiper.destroy(true, true);
    swiper = new Swiper(lb.querySelector('.swiper'), {
      initialSlide: index, speed: 900, keyboard: { enabled: true }, grabCursor: true,
      navigation: { nextEl: lb.querySelector('.swiper-button-next'), prevEl: lb.querySelector('.swiper-button-prev') },
      pagination: { el: lb.querySelector('.lb-count'), type: 'fraction' }
    });
    lb.classList.add('open'); lb.setAttribute('aria-hidden', 'false');
    App.lenis && App.lenis.stop();
    lb.querySelector('.lightbox__close').focus();
  }
  function close() { lb.classList.remove('open'); lb.setAttribute('aria-hidden', 'true'); App.lenis && App.lenis.start(); }
  grid.addEventListener('click', e => { const c = e.target.closest('.pcard'); if (c) open(+c.dataset.index); });
  grid.addEventListener('keydown', e => { const c = e.target.closest('.pcard'); if (c && (e.key === 'Enter' || e.key === ' ')) { e.preventDefault(); open(+c.dataset.index); } });
  lb.querySelector('.lightbox__close').addEventListener('click', close);
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && lb.classList.contains('open')) close(); });
})();
