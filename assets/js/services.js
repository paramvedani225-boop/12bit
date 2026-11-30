/* Services page: a framed photo preview follows the pointer over service rows that have a hero image.
   Desktop (fine pointer) only; touch devices simply use the rows as links. */
(function () {
  const App = window.App || {};
  const float = document.querySelector('.svc-float');
  if (!float || App.reduced || !window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
  const img = float.querySelector('img');
  const xTo = gsap.quickTo(float, 'x', { duration: .6, ease: 'power3' });
  const yTo = gsap.quickTo(float, 'y', { duration: .6, ease: 'power3' });
  let current = '';

  document.querySelectorAll('.svc-row[data-img]').forEach(row => {
    row.addEventListener('mouseenter', () => {
      const src = row.dataset.img;
      if (src !== current) { img.src = src; current = src; }
      float.classList.add('is-on');
    });
    row.addEventListener('mouseleave', () => float.classList.remove('is-on'));
  });
  window.addEventListener('mousemove', e => { xTo(e.clientX + 70); yTo(e.clientY - 150); });
})();
