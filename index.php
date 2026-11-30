<?php
require __DIR__ . '/includes/bootstrap.php';

$page        = 'home';
$title       = $SITE['studioName'] . ' — Cinematic Photography Studio';
$description = 'Cinematic wedding, portrait, fashion, product and commercial photography.';
/* Hero slider: landscape photos only, so they fill the frame without awkward crops */
$heroSlides  = array_slice(array_values(array_filter($DATA['photos'], fn($p) => $p['shape'] === 'wide')), 0, 8);
$preload     = [$heroSlides[0]['src']];

/* Floating gallery positions (echo of scene 4 of the hero video) */
$spots = [
  ['l' => 2, 't' => 4, 'w' => 20, 'p' => .35], ['l' => 27, 't' => 0, 'w' => 15, 'p' => .6], ['l' => 72, 't' => 3, 'w' => 22, 'p' => .3],
  ['l' => 5, 't' => 52, 'w' => 17, 'p' => .5], ['l' => 78, 't' => 50, 'w' => 17, 'p' => .7], ['l' => 24, 't' => 74, 'w' => 14, 'p' => .25],
  ['l' => 58, 't' => 76, 'w' => 19, 'p' => .45], ['l' => 50, 't' => 6, 'w' => 12, 'p' => .8],
];

require __DIR__ . '/includes/header.php';
?>

  <!-- Loader: wordmark letters rise, counter + hairline progress, then the curtain lifts -->
  <div class="loader" role="status" aria-label="Loading">
    <div class="loader__word" aria-hidden="true"><?php foreach (mb_str_split($SITE['studioName']) as $ch): ?><span class="loader__ch"><i><?= $ch === ' ' ? '&nbsp;' : e($ch) ?></i></span><?php endforeach; ?></div>
    <div class="loader__foot">
      <span class="loader__tag"><?= e($SITE['tagline']) ?></span>
      <span class="loader__num">000</span>
    </div>
    <div class="loader__bar"><i></i></div>
  </div>

  <main>
    <!-- HERO: frame-by-frame photo slider -->
    <section class="hero-slider" aria-label="Intro" aria-roledescription="carousel">
      <div class="hs__frame">
<?php foreach ($heroSlides as $i => $ph): ?>
        <div class="hs__slide<?= $i === 0 ? ' is-active' : '' ?> <?= wm_class($ph) ?>" data-title="<?= e($ph['title']) ?>" data-cat="<?= e($ph['cat']) ?>"<?= $i ? ' aria-hidden="true"' : '' ?>>
          <img src="<?= e($ph['src']) ?>" alt="<?= e($ph['title'] . ' — ' . $ph['cat']) ?>"<?= $i === 0 ? ' fetchpriority="high"' : ' loading="lazy"' ?> decoding="async"<?= img_pos($ph) ?>>
        </div>
<?php endforeach; ?>
        <div class="hero-shade"></div>

        <div class="hero-layer hero-layer--intro">
          <span class="eyebrow mb-4">Cinematic Photography Studio</span>
          <h1 class="display-xl">WE CREATE<br><span class="italic gold">VISUAL</span> STORIES.</h1>
          <div class="sub">
            <p class="label m-0" style="color:var(--text)">Weddings. Portraits. Fashion. Commercial.</p>
            <div class="d-flex gap-2 flex-wrap">
              <a href="photography.php" class="btn-lux btn-lux--solid"><span>Explore our work</span><span class="arr"></span></a>
              <a href="contact.php" class="btn-lux"><span>Start a project</span></a>
            </div>
          </div>
        </div>

        <div class="hero-meta">
          <div class="hs__count" aria-live="polite"><b>01</b> / <?= num2(count($heroSlides)) ?></div>
          <div class="hs__bars" role="tablist" aria-label="Choose photo">
<?php foreach ($heroSlides as $i => $ph): ?>
            <button class="hs__bar<?= $i === 0 ? ' is-active' : '' ?>" role="tab" aria-label="Photo <?= $i + 1 ?>: <?= e($ph['title']) ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"><i></i></button>
<?php endforeach; ?>
          </div>
          <div class="hs__cap"><span class="hs__cap-t"><?= e($heroSlides[0]['title']) ?></span> · <span class="hs__cap-c"><?= e($heroSlides[0]['cat']) ?></span></div>
        </div>
      </div>
    </section>

    <!-- Intro -->
    <section class="section section--intro">
      <div class="container-lux">
        <div class="intro-grid">
          <div><span class="eyebrow" data-reveal="fade"><b>N° 01</b> The Studio</span></div>
          <div>
            <p class="statement" data-reveal="scrub">An independent studio crafting <em>cinematic</em> photography for people and brands who refuse to be ordinary.</p>
            <p class="lead-lux mt-4" data-reveal="fade">We work where light, composition and story meet — from a single product still to a three-day wedding.</p>
            <a href="about.php" class="link-line mt-4" data-reveal="fade">About the studio</a>
          </div>
        </div>
        <div class="stats">
          <div class="stat"><div class="num" data-count="12" data-suffix="+">0</div><span class="label">Years behind the lens</span></div>
          <div class="stat"><div class="num" data-count="340" data-suffix="+">0</div><span class="label">Projects delivered</span></div>
          <div class="stat"><div class="num" data-count="85">0</div><span class="label">Happy clients</span></div>
          <div class="stat"><div class="num" data-count="18">0</div><span class="label">Awards & features</span></div>
        </div>
      </div>
    </section>

    <!-- Selected projects (horizontal scroll) -->
    <section class="hp section--tight bg-2" aria-label="Selected projects">
      <div class="container-lux">
        <div class="hp__head">
          <div><span class="eyebrow"><b>N° 02</b> Selected Projects</span><h2 class="display-l mt-3" data-reveal="text">Selected <span class="italic gold">work.</span></h2></div>
          <p class="lead-lux m-0">Weddings, pre-wedding stories and studio portraits from recent commissions.</p>
        </div>
      </div>
      <div class="hp__track">
<?php foreach ($DATA['projects'] as $i => $p): ?>
        <a class="hp__item hover-zoom" href="project.php?id=<?= e(urlencode($p['slug'])) ?>" data-cursor="view">
          <div class="frame">
            <div class="media media--8x5 <?= wm_class($p) ?>"><img src="<?= e($p['cover']) ?>" alt="<?= e($p['title'] . ' — ' . $p['category']) ?>" decoding="async"<?= img_pos($p) ?>></div>
          </div>
          <div class="proj-meta">
            <div><span class="label"><?= e($p['category']) ?> · <?= e($p['year']) ?></span><h3 class="mt-2"><?= e($p['title']) ?></h3><p><?= e($p['short']) ?></p></div>
            <span class="proj-num"><?= num2($i + 1) ?></span>
          </div>
          <span class="link-line mt-3">View project</span>
        </a>
<?php endforeach; ?>
      </div>
    </section>

    <!-- A wedding in four chapters: pinned; each photo wipes over the last as you scroll -->
<?php
$chapters = [
  ['src' => 'assets/images/gallery/wedding/joyful-haldi-celebration-in-bloom.webp',        'k' => 'Haldi',       't' => 'Turmeric & laughter', 'l' => 'The morning begins in yellow — marigolds, family and the first happy tears.'],
  ['src' => 'assets/images/gallery/wedding/golden-hour-indian-wedding-baraat.webp',        'k' => 'Baraat',      't' => 'The arrival',         'l' => 'Dhol, dust and colour as the groom arrives — loud, joyful and unrepeatable.'],
  ['src' => 'assets/images/gallery/wedding/golden-palace-wedding-celebration.webp',        'k' => 'Celebration', 't' => 'Under the lights',    'l' => 'An evening of vows, music and the people who matter most.'],
  ['src' => 'assets/images/gallery/wedding/tearful-indian-wedding-sendoff.webp',           'k' => 'Vidaai',      't' => 'The farewell',        'l' => 'The quietest moment of the day — and the one every family keeps.'],
];
?>
    <section class="story noir" aria-label="A wedding in four chapters">
      <div class="story__pin">
        <div class="container-lux story__grid">
          <div class="story__copy">
            <span class="eyebrow"><b>N° 03</b> A wedding story</span>
            <h2 class="display-l mt-3">One day, <span class="italic gold">four chapters.</span></h2>
            <div class="story__chapters">
<?php foreach ($chapters as $i => $c): ?>
              <div class="story__ch<?= $i === 0 ? ' is-on' : '' ?>">
                <span class="story__k"><b><?= num2($i + 1) ?></b> <?= e($c['k']) ?></span>
                <h3 class="display-m"><?= e($c['t']) ?></h3>
                <p class="lead-lux m-0"><?= e($c['l']) ?></p>
              </div>
<?php endforeach; ?>
            </div>
            <div class="story__dots" aria-hidden="true"><?php foreach ($chapters as $i => $c): ?><i class="<?= $i === 0 ? 'is-on' : '' ?>"></i><?php endforeach; ?></div>
          </div>
          <div class="story__stage frame">
<?php foreach ($chapters as $i => $c): $ph = photo_by_src($c['src']); ?>
            <div class="story__img media <?= wm_class($ph) ?>"><img src="<?= e($c['src']) ?>" alt="<?= e($c['k'] . ' — ' . $c['t']) ?>" loading="lazy"<?= img_pos($ph) ?>></div>
<?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>

    <!-- Floating gallery (echo of scene 4) -->
    <section class="section" aria-label="Gallery">
      <div class="container-lux">
        <div class="float-gal">
<?php foreach (array_slice($DATA['photos'], 0, count($spots)) as $i => $ph): $s = $spots[$i]; ?>
          <a href="photography.php" class="frame hover-zoom" style="left:<?= $s['l'] ?>%;top:<?= $s['t'] ?>%;width:<?= $s['w'] ?>%" data-parallax="<?= $s['p'] ?>" data-cursor="view">
            <div class="media media--4x5 <?= wm_class($ph, true) ?>"><img src="<?= e($ph['src']) ?>" alt="<?= e($ph['title'] . ' — ' . $ph['cat']) ?>" loading="lazy"<?= img_pos($ph) ?>></div></a>
<?php endforeach; ?>
          <div class="center-copy">
            <a href="photography.php" class="seal" aria-label="View the gallery"><svg viewBox="0 0 200 200" aria-hidden="true"><defs><path id="sealPath" d="M100,100 m-78,0 a78,78 0 1,1 156,0 a78,78 0 1,1 -156,0"/></defs><text><textPath href="#sealPath" textLength="486" lengthAdjust="spacing">12 Bit Stories · Cinematic Photography · </textPath></text></svg><span class="seal__core">View</span></a>
            <span class="eyebrow"><b>N° 04</b> The Gallery</span>
            <h2 class="display-l mt-3" data-reveal="text">Beyond the <span class="italic gold">frame.</span></h2>
            <a href="photography.php" class="btn-lux mt-4"><span>View the gallery</span><span class="arr"></span></a>
          </div>
        </div>
      </div>
    </section>

    <!-- Editorial quote -->
    <section class="section quote-sec">
      <div class="container-lux">
        <span class="eyebrow eyebrow--center" data-reveal="fade">Our way</span>
        <blockquote class="quote" data-reveal="scrub">We don't stage your day. We <em>wait</em> for it — the glance, the laugh, the quiet before the vows.</blockquote>
        <p class="label mt-4" data-reveal="fade">— <?= e($SITE['studioName']) ?></p>
      </div>
    </section>

    <!-- Photo strip -->
    <div class="strip" aria-label="Recent photographs">
      <div class="strip__track">
<?php $stripPhotos = array_slice($DATA['photos'], 0, 10); foreach ([0, 1] as $copy): foreach ($stripPhotos as $ph): ?>
        <figure class="strip__item"<?= $copy ? ' aria-hidden="true"' : '' ?>><div class="media <?= wm_class($ph, true) ?>"><img src="<?= e($ph['src']) ?>" alt="<?= $copy ? '' : e($ph['title']) ?>" loading="lazy"<?= img_pos($ph) ?>></div></figure>
<?php endforeach; endforeach; ?>
      </div>
    </div>

    <!-- Services teaser -->
    <section class="section bg-2">
      <div class="container-lux">
        <span class="eyebrow"><b>N° 05</b> Services</span>
        <h2 class="display-l mt-3 mb-5" data-reveal="text">Every story. <span class="italic gold">One eye.</span></h2>
        <div class="svc-split">
<?php foreach (['People & Weddings', 'Brands & Commercial'] as $group): ?>
          <div class="svc-col">
            <h3 class="display-s"><?= e($group) ?></h3>
            <ul class="svc-list">
<?php foreach ($DATA['services'][$group] as $i => $s): ?>
              <li><a href="service.php?id=<?= e(urlencode($s['slug'])) ?>"><?= e($s['name']) ?> <small><?= num2($i + 1) ?></small></a></li>
<?php endforeach; ?>
            </ul>
            <a href="services.php" class="link-line">All <?= e(strtolower($group)) ?> services</a>
          </div>
<?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Type slider: three rows of service names drifting in alternate directions, with floating B&W photos -->
<?php
$allSvc   = array_merge(...array_values($DATA['services']));
$typeRows = array_chunk(array_column($allSvc, 'name'), (int) ceil(count($allSvc) / 3));
?>
    <section class="tslide" aria-label="What we photograph">
      <p class="sr-only"><?= e(implode('. ', array_column($allSvc, 'name'))) ?>.</p>
      <div class="tslide__rows" aria-hidden="true">
<?php foreach ($typeRows as $r => $names): $line = implode('. ', $names) . '. '; ?>
        <div class="tslide__row<?= $r % 2 ? ' tslide__row--rev' : '' ?>"><div class="tslide__track"><span><?= e($line) ?></span><span><?= e($line) ?></span></div></div>
<?php endforeach; ?>
      </div>
      <figure class="tslide__pic tslide__pic--a" aria-hidden="true"><img src="assets/images/gallery/studio/warm-studio-portrait-of-a-smiling-man.webp" alt="" loading="lazy" style="object-position:center 25%"></figure>
      <figure class="tslide__pic tslide__pic--b" aria-hidden="true"><img src="assets/images/gallery/wedding/joyful-haldi-celebration-in-bloom.webp" alt="" loading="lazy"></figure>
    </section>
  </main>

<?php
$pageJs = ['assets/js/hero-slider.js', 'assets/js/home.js'];
require __DIR__ . '/includes/footer.php';
