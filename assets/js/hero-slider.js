/* ==========================================================
   HERO — frame-by-frame photo slider
   - each photo wipes in over the previous one with a slow Ken Burns zoom
   - segmented progress bars (clickable), counter and caption
   - pauses while the tab is hidden or the hero is off-screen
   ========================================================== */
(function () {
  const App = window.App;
  const hero = document.querySelector('.hero-slider');
  if (!hero) return;

  const slides = [...hero.querySelectorAll('.hs__slide')];
  const bars = [...hero.querySelectorAll('.hs__bar')];
  const countEl = hero.querySelector('.hs__count b');
  const capT = hero.querySelector('.hs__cap-t');
  const capC = hero.querySelector('.hs__cap-c');
  const DURATION = App.reduced ? 7 : 5.5;   // seconds each photo stays
  let index = 0, barTween = null, zoomTween = null, busy = false, visible = true;

  /* ---------- loader progress: wait for the first few photos ---------- */
  const decode = img => (img.complete && img.naturalWidth) ? Promise.resolve()
    : (img.decode ? img.decode() : new Promise((r, j) => { img.onload = r; img.onerror = j; })).catch(() => {});
  const first = slides.slice(0, 3).map(s => s.querySelector('img'));
  first.forEach(img => img.removeAttribute('loading'));
  let loaded = 0;
  App.heroReady = Promise.all(first.map(img => decode(img).then(() => {
    App.onHeroProgress && App.onHeroProgress(++loaded / first.length);
  })));
  // warm the rest in the background once the first photos are in
  App.heroReady.then(() => slides.slice(3).forEach(s => { const img = s.querySelector('img'); img.removeAttribute('loading'); }));

  /* ---------- helpers ---------- */
  const pad = n => String(n).padStart(2, '0');
  function setMeta(i) {
    countEl.textContent = pad(i + 1);
    capT.textContent = slides[i].dataset.title;
    capC.textContent = slides[i].dataset.cat;
    bars.forEach((b, k) => {
      b.classList.toggle('is-active', k === i);
      b.classList.toggle('is-done', k < i);
      b.setAttribute('aria-selected', k === i ? 'true' : 'false');
    });
    slides.forEach((s, k) => s.setAttribute('aria-hidden', k === i ? 'false' : 'true'));
  }
  function kenBurns(slide) {
    if (zoomTween) zoomTween.kill();
    if (App.reduced) return;
    zoomTween = gsap.fromTo(slide.querySelector('img'), { scale: 1.12 }, { scale: 1, duration: DURATION + 1.6, ease: 'none' });
  }
  function runBar(i) {
    if (barTween) barTween.kill();
    bars.forEach((b, k) => gsap.set(b.querySelector('i'), { scaleX: k < i ? 1 : 0 }));
    barTween = gsap.to(bars[i].querySelector('i'), { scaleX: 1, duration: DURATION, ease: 'none', onComplete: () => go(index + 1) });
    if (!visible || document.hidden) barTween.pause();
  }

  /* ---------- transition ---------- */
  function go(next) {
    next = (next + slides.length) % slides.length;
    if (next === index || busy) return;
    busy = true;
    const prev = slides[index], cur = slides[next];
    const forward = next > index || (index === slides.length - 1 && next === 0);
    index = next;
    setMeta(index);
    slides.forEach(s => s.classList.remove('is-top'));
    cur.classList.add('is-active', 'is-top');
    kenBurns(cur);
    const from = forward ? 'inset(0 0 0 100%)' : 'inset(0 100% 0 0)';
    gsap.fromTo(cur, { clipPath: App.reduced ? 'inset(0 0 0 0)' : from, autoAlpha: App.reduced ? 0 : 1 },
      { clipPath: 'inset(0 0 0 0)', autoAlpha: 1, duration: App.reduced ? .8 : 1.4, ease: 'expo.inOut',
        onComplete: () => { prev.classList.remove('is-active'); gsap.set(prev, { clearProps: 'clipPath,opacity,visibility' }); busy = false; } });
    // the outgoing photo dims under the incoming one (no sideways move, so no gap at the edge)
    if (!App.reduced) gsap.fromTo(prev.querySelector('img'), { filter: 'brightness(1)' }, { filter: 'brightness(.45)', duration: 1.4, ease: 'expo.inOut',
      onComplete: () => gsap.set(prev.querySelector('img'), { clearProps: 'filter' }) });
    runBar(index);
  }

  bars.forEach((b, k) => b.addEventListener('click', () => go(k)));
  hero.addEventListener('keydown', e => {
    if (e.key === 'ArrowRight') go(index + 1);
    if (e.key === 'ArrowLeft') go(index - 1);
  });

  /* ---------- pause when not visible ---------- */
  const sync = () => { if (!barTween) return; (visible && !document.hidden) ? barTween.resume() : barTween.pause(); };
  document.addEventListener('visibilitychange', sync);
  new IntersectionObserver(([en]) => { visible = en.isIntersecting; sync(); }, { threshold: .15 }).observe(hero);

  /* ---------- start after the loader has opened ---------- */
  setMeta(0);
  kenBurns(slides[0]);
  Promise.race([App.heroReady, new Promise(r => setTimeout(r, 3500))]).then(() => setTimeout(() => runBar(0), 3200));

  /* scroll: the framed print opens out to a full-bleed image (pinned briefly), then the headline drifts away */
  if (!App.reduced) {
    const frame = hero.querySelector('.hs__frame');
    gsap.matchMedia().add('(min-width: 768px)', () => {
      gsap.timeline({ scrollTrigger: { trigger: hero, start: 'top top', end: '+=75%', scrub: .6, pin: true, anticipatePin: 1 } })
        .to(frame, { top: 0, left: 0, right: 0, bottom: 0, borderRadius: 0, ease: 'none' }, 0)
        .to('.hero-layer--intro', { yPercent: -12, ease: 'none' }, 0);
    });
    gsap.to('.hero-layer--intro', { autoAlpha: .15, ease: 'none',
      scrollTrigger: { trigger: hero, start: 'top -60%', end: 'bottom top', scrub: true } });
  }
})();
