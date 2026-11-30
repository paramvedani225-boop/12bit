/* Homepage: loader, hero intro, horizontal projects scroll. */
(function () {
  const App = window.App;

  /* Project cards and floating gallery frames are rendered by index.php */
  const track = document.querySelector('.hp__track');

  /* ---------- Horizontal scroll (desktop only) ---------- */
  if (!App.reduced) {
    gsap.matchMedia().add('(min-width: 992px)', () => {
      const dist = () => Math.max(0, track.scrollWidth - window.innerWidth);
      // Lenis already smooths the scroll, so a short scrub keeps the slide tight and in sync
      gsap.to(track, {
        x: () => -dist(), ease: 'none',
        scrollTrigger: { trigger: '.hp', start: 'top top', end: () => '+=' + dist(), pin: true, pinSpacing: true, anticipatePin: 1, scrub: 0.4, invalidateOnRefresh: true }
      });
      // fade the cards in once when the section arrives (they move sideways, so per-card scroll reveals don't fit)
      gsap.from('.hp__item', { autoAlpha: 0, y: 40, duration: 1, stagger: .08, ease: 'expo.out', scrollTrigger: { trigger: '.hp', start: 'top 70%' } });
    });
  }

  /* ---------- Loader → hero intro ---------- */
  const loader = document.querySelector('.loader');
  const num = loader.querySelector('.loader__num');
  const bar = loader.querySelector('.loader__bar i');
  const chars = loader.querySelectorAll('.loader__ch i');
  const shown = { v: 0 };
  // letters rise in as soon as the page starts
  gsap.from(chars, { yPercent: 115, duration: 1.1, stagger: .045, ease: 'expo.out', delay: .1 });
  gsap.from('.loader__foot > *', { autoAlpha: 0, y: 12, duration: .8, stagger: .1, ease: 'expo.out', delay: .4 });
  App.onHeroProgress = p => {
    gsap.to(shown, { v: p * 100, duration: .6, ease: 'power2.out', overwrite: true, onUpdate: () => {
      num.textContent = String(Math.round(shown.v)).padStart(3, '0');
      bar.style.transform = `scaleX(${shown.v / 100})`;
    } });
  };
  const intro = () => {
    const tl = gsap.timeline();
    tl.to(chars, { yPercent: -115, duration: .8, stagger: .03, ease: 'expo.in' })
      .to('.loader__foot, .loader__bar', { autoAlpha: 0, duration: .4 }, '<')
      .to(loader, { clipPath: 'inset(0% 0 100% 0)', duration: 1.2, ease: 'expo.inOut' }, '-=.25')
      .set(loader, { display: 'none' })
      .from('.hero-layer--intro .wi', { yPercent: 110, duration: 1.3, stagger: .06, ease: 'expo.out' }, '-=.55')
      .from('.hero-layer--intro .sub > *, .hero-meta', { autoAlpha: 0, y: 20, duration: 1, stagger: .1, ease: 'expo.out' }, '-=.9');
  };
  // split headline words for the intro (no scroll trigger)
  document.querySelectorAll('.hero-layer--intro .display-xl').forEach(el => {
    el.innerHTML = el.innerHTML.replace(/(<br>)|([^\s<>]+)(?![^<]*>)/g, (m, br, w) => br ? br : `<span class="w"><span class="wi">${w}</span></span>`);
  });
  Promise.race([App.heroReady, new Promise(r => setTimeout(r, 3500))]).then(() => {
    App.onHeroProgress(1);
    setTimeout(intro, 900);
  });
})();

/* ---------- Wedding story: pinned, photos wipe up over each other, chapter text follows ---------- */
(function () {
  const App = window.App;
  const story = document.querySelector('.story');
  if (!story) return;
  const imgs = [...story.querySelectorAll('.story__img')];
  const chs = [...story.querySelectorAll('.story__ch')];
  const dots = [...story.querySelectorAll('.story__dots i')];
  const n = imgs.length;
  let cur = 0;
  const setChapter = i => {
    if (i === cur) return;
    cur = i;
    chs.forEach((c, k) => c.classList.toggle('is-on', k === i));
    dots.forEach((d, k) => d.classList.toggle('is-on', k <= i));
  };
  if (App.reduced) { story.classList.add('is-static'); return; }

  gsap.set(imgs.slice(1), { clipPath: 'inset(100% 0 0 0)' });
  const tl = gsap.timeline({
    defaults: { ease: 'none' },
    scrollTrigger: {
      trigger: story, start: 'top top', end: () => '+=' + window.innerHeight * (n - .3), scrub: .8, pin: '.story__pin', anticipatePin: 1,
      onUpdate: self => setChapter(Math.min(n - 1, Math.floor(self.progress * n * .999 + .25)))
    }
  });
  imgs.forEach((img, i) => {
    tl.fromTo(img.querySelector('img'), { scale: 1.18 }, { scale: 1, duration: 1 }, i === 0 ? 0 : i - .6);
    if (i > 0) tl.to(img, { clipPath: 'inset(0% 0 0 0)', duration: .6 }, i - .6)
                .to(imgs[i - 1].querySelector('img'), { scale: .92, filter: 'brightness(.6)', duration: .6 }, i - .6);
  });
})();
