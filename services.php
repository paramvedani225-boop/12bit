<?php
require __DIR__ . '/includes/bootstrap.php';

$page        = 'services';
$title       = 'Photography Services — ' . $SITE['studioName'];
$description = 'Wedding, pre-wedding, portrait, family, event, commercial, product, fashion, food and architecture photography.';

$groupTitles = [
  'People & Weddings'   => 'People &amp; <span class="italic gold">Weddings</span>',
  'Brands & Commercial' => 'Brands &amp; <span class="italic gold">Commercial</span>',
  'Add-ons'             => 'Add-<span class="italic gold">ons</span>',
];

$SVC_DETAILS = require __DIR__ . '/includes/service-details.php';   // hero images for the hover preview
$DETAILS     = $SVC_DETAILS;                                          // header.php reuses it for the nav dropdown

require __DIR__ . '/includes/header.php';
?>
  <main>
    <section class="sp-hero">
      <div class="container-lux sp-hero__grid">
        <div class="sp-hero__copy">
          <span class="sp-hero__idx" data-reveal="fade">N° 03 <i></i> Services</span>
          <h1 class="display-xl" data-reveal="text">What we <span class="italic gold">photograph.</span></h1>
          <p class="lead-lux mt-4" data-reveal="fade">From your wedding day to your next product launch — every shoot is planned, lit and edited with the same cinematic care.</p>
          <div class="sp-hero__chips" data-reveal="fade">
<?php foreach ($DATA['services'] as $group => $items): ?>
            <a href="#<?= e(strtolower(preg_replace('/[^a-z]+/i', '-', $group))) ?>" class="sp-chip"><b><?= num2(count($items)) ?></b><?= e($group) ?></a>
<?php endforeach; ?>
          </div>
        </div>
        <figure class="sp-hero__media">
          <div class="frame"><div class="media media--4x5 wm" data-reveal="clip"><img src="assets/images/gallery/pre-wedding/golden-hour-palace-stroll.webp" alt="Couple walking through heritage arches at golden hour" fetchpriority="high"></div></div>
          <figcaption class="label">Palace Stroll — Pre-Wedding</figcaption>
        </figure>
      </div>
      <div class="container-lux"><div class="sp-hero__bar" data-reveal="fade"><span><b>N° 03</b> Services</span><span><?= num2(count(array_merge(...array_values($DATA['services'])))) ?> disciplines</span><span><?= e($SITE['city']) ?> &amp; worldwide</span><span class="sp-hero__scroll">Scroll <i></i></span></div></div>
    </section>
    <section class="pb-5">
      <div class="container-lux">
<?php $g = 0; foreach ($DATA['services'] as $group => $items): $g++; ?>
        <div class="svc-group" id="<?= e(strtolower(preg_replace('/[^a-z]+/i', '-', $group))) ?>">
          <div class="svc-group__head"><span class="svc-group__n"><?= num2($g) ?></span><h2 class="display-m" data-reveal="text"><?= $groupTitles[$group] ?? e($group) ?></h2><span class="label"><?= num2(count($items)) ?> services</span></div>
<?php foreach ($items as $i => $s): $img = $SVC_DETAILS[$s['slug']]['hero'] ?? ''; ?>
          <div class="svc-row"<?= $img ? ' data-img="' . e($img) . '"' : '' ?>>
            <span class="n"><?= num2($i + 1) ?></span>
            <h3><a href="service.php?id=<?= e(urlencode($s['slug'])) ?>"><?= e($s['name']) ?></a></h3>
            <p><?= e($s['desc']) ?></p>
            <div class="svc-row__links"><a href="service.php?id=<?= e(urlencode($s['slug'])) ?>" class="link-line">Details</a><a href="contact.php?type=<?= e(rawurlencode($s['name'])) ?>" class="link-line">Enquire</a></div>
          </div>
<?php endforeach; ?>
        </div>
<?php endforeach; ?>
      </div>
    </section>
    <section class="section noir">
      <div class="container-lux">
        <span class="eyebrow">How a shoot works</span>
        <h2 class="display-l mt-3 mb-5" data-reveal="text">From first call to <span class="italic gold">final frame.</span></h2>
        <div class="method">
          <div class="method__step" data-reveal="fade"><span class="n">01</span><h4>Consult</h4><p>A short call to understand the occasion or brief, the people, the places and your budget.</p></div>
          <div class="method__step" data-reveal="fade" data-delay=".1"><span class="n">02</span><h4>Plan</h4><p>Moodboard, shot list, locations and timings — so the day itself feels relaxed.</p></div>
          <div class="method__step" data-reveal="fade" data-delay=".2"><span class="n">03</span><h4>Shoot</h4><p>We work quietly and with intent, guiding when needed and observing when it matters.</p></div>
          <div class="method__step" data-reveal="fade" data-delay=".3"><span class="n">04</span><h4>Deliver</h4><p>Hand-edited, colour-graded images in a private online gallery, plus albums and prints if you wish.</p></div>
        </div>
      </div>
    </section>
    <section class="section">
      <div class="container-lux about-split">
        <div class="frame"><div class="media media--4x5 wm" data-reveal="iris"><img src="assets/images/gallery/wedding/serene-south-asian-bridal-portrait.webp" alt="Bridal portrait by the window" loading="lazy" style="object-position:center 25%"></div></div>
        <div>
          <span class="eyebrow">Book a shoot</span>
          <h2 class="display-l mt-3" data-reveal="text">One studio. <span class="italic gold">Every frame.</span></h2>
          <p class="lead-lux mt-4" data-reveal="fade">Tell us the date, the place and what matters most to you. We'll reply with availability and a tailored quote within two working days.</p>
          <a href="contact.php" class="btn-lux btn-lux--solid mt-4"><span>Check availability</span><span class="arr"></span></a>
        </div>
      </div>
    </section>
  </main>
  <div class="svc-float" aria-hidden="true"><img alt=""></div>

<?php
$pageJs = ['assets/js/services.js'];
require __DIR__ . '/includes/footer.php';
