<?php
require __DIR__ . '/includes/bootstrap.php';

$page        = 'photography';
$title       = 'Photography Portfolio — ' . $SITE['studioName'];
$description = 'Wedding, pre-wedding and studio portrait photography portfolio.';
$extraCss    = ['assets/vendor/swiper-bundle.min.css'];

$cats    = array_merge(['All'], $DATA['photoCategories']);
$current = in_array($_GET['cat'] ?? '', $cats, true) ? $_GET['cat'] : 'All';
$list    = $current === 'All' ? $DATA['photos'] : array_values(array_filter($DATA['photos'], fn($p) => $p['cat'] === $current));

/* editorial grid layout by image shape (see photo_layout in includes/bootstrap.php) */
$layout = photo_layout(array_column($list, 'shape'));
$ratio  = ['wide' => 'media--3x2', 'tall' => 'media--4x5', 'square' => 'media--1x1'];

/* Chapter intro shown above the grid for each category (edit the copy here) */
$intros = [
  'All'         => ['The full <em>collection</em>', 'Weddings, pre-wedding stories and studio portraits — every frame we are proud of.'],
  'Wedding'     => ['The <em>wedding</em> day', 'Rituals, laughter and the quiet in-between — the whole day, told honestly.'],
  'Pre-Wedding' => ['Before the <em>vows</em>', 'Golden light, real places and the two of you — unhurried, unposed and entirely yours.'],
  'Studio'      => ['In the <em>studio</em>', 'Portraits shaped by light and stillness, made to show character.'],
];

/* Hero collage: one tall wedding portrait, one wide pre-wedding, one studio square */
$firstOf  = fn(string $cat, string $shape) => array_values(array_filter($DATA['photos'], fn($p) => $p['cat'] === $cat && $p['shape'] === $shape))[0] ?? $DATA['photos'][0];
$heroPics = [$firstOf('Wedding', 'tall'), $firstOf('Pre-Wedding', 'wide'), $firstOf('Studio', 'square')];
/* Closing CTA: two portraits either side */
$ctaPics  = [$firstOf('Wedding', 'tall'), $firstOf('Studio', 'square')];
$tallWed  = array_values(array_filter($DATA['photos'], fn($p) => $p['cat'] === 'Wedding' && $p['shape'] === 'tall'));
if (count($tallWed) > 1) $ctaPics[0] = $tallWed[1];

require __DIR__ . '/includes/header.php';
?>
  <main>
    <section class="page-hero ph-hero">
      <div class="container-lux">
        <div class="ph-hero__grid">
          <div>
            <span class="eyebrow" data-reveal="fade">Photography Portfolio</span>
            <h1 class="display-xl" data-reveal="text">Light, held <span class="italic gold">still.</span></h1>
            <p class="lead-lux mt-4 mb-0" data-reveal="fade">Weddings, pre-wedding stories and studio portraits — composed, cinematic and deliberate. Select a category or open any frame full-screen.</p>
            <div class="ph-hero__stats" data-reveal="fade">
<?php foreach ($DATA['photoCategories'] as $c): $n = count(array_filter($DATA['photos'], fn($p) => $p['cat'] === $c)); ?>
              <a href="photography.php?cat=<?= e(urlencode($c)) ?>" class="ph-stat"><b><?= num2($n) ?></b><span><?= e($c) ?></span></a>
<?php endforeach; ?>
            </div>
          </div>
          <div class="ph-stack" aria-hidden="true">
<?php foreach ($heroPics as $k => $hp): ?>
            <div class="ph-stack__item ph-stack__item--<?= $k + 1 ?>" data-parallax="<?= [.25, .5, .15][$k] ?>"><div class="frame"><div class="media <?= $ratio[$hp['shape']] ?> <?= wm_class($hp, true) ?>"><img src="<?= e($hp['src']) ?>" alt=""<?= $k ? ' loading="lazy"' : '' ?><?= img_pos($hp) ?>></div></div></div>
<?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>
    <section class="pb-5">
      <div class="filters-bar">
        <div class="container-lux filters-bar__inner">
          <div class="filters" role="toolbar" aria-label="Filter by category">
<?php foreach ($cats as $c):
  $n = $c === 'All' ? count($DATA['photos']) : count(array_filter($DATA['photos'], fn($p) => $p['cat'] === $c)); ?>
            <a class="filter-btn <?= $c === $current ? 'active' : '' ?>" data-cat="<?= e($c) ?>" href="photography.php<?= $c === 'All' ? '' : '?cat=' . e(urlencode($c)) ?>"><?= e($c) ?><sup><?= $n ?></sup></a>
<?php endforeach; ?>
          </div>
          <span class="label filters-count" aria-live="polite">Showing <b><?= num2(count($list)) ?></b> frames</span>
        </div>
      </div>
      <div class="container-lux">
        <div class="ph-intro">
<?php foreach ($intros as $c => [$h, $t]):
  $n = $c === 'All' ? count($DATA['photos']) : count(array_filter($DATA['photos'], fn($p) => $p['cat'] === $c)); ?>
          <div class="ph-intro__item" data-cat="<?= e($c) ?>"<?= $c === $current ? '' : ' hidden' ?>>
            <span class="ph-intro__n"><?= num2($n) ?><small>frames</small></span>
            <h2 class="display-l"><?= $h ?></h2>
            <p class="lead-lux m-0"><?= e($t) ?></p>
          </div>
<?php endforeach; ?>
        </div>
        <div class="pgrid">
<?php foreach ($list as $i => $p): $L = $layout[$i]; ?>
          <figure class="pcard hover-zoom span-<?= $L['span'] ?><?= $L['feature'] ? ' pcard--feature' : '' ?><?= $L['solo'] ? ' pcard--solo' : '' ?> m-0" data-index="<?= $i ?>" data-cursor="view" tabindex="0" role="button" aria-label="Open <?= e($p['title']) ?>">
            <div class="frame"><div class="media <?= $L['ratio'] ?> <?= wm_class($p, true) ?>" data-reveal="clip"><img src="<?= e($p['src']) ?>" alt="<?= e($p['title'] . ' — ' . $p['cat']) ?> photography" loading="lazy"<?= img_pos($p) ?>></div><span class="pcard__view">View</span></div>
            <figcaption class="pcard__cap"><span class="pcard__n"><?= num2($i + 1) ?></span><div><h3><?= e($p['title']) ?></h3><p><?= e($p['desc']) ?></p></div><span class="label"><?= e($p['cat']) ?></span></figcaption>
          </figure>
<?php endforeach; ?>
        </div>
      </div>
    </section>
    <section class="section ph-cta">
      <div class="container-lux text-center">
        <div class="ph-cta__pic ph-cta__pic--l" aria-hidden="true"><div data-parallax="0.4"><div class="frame"><div class="media media--4x5"><img src="<?= e($ctaPics[0]['src']) ?>" alt="" loading="lazy"<?= img_pos($ctaPics[0]) ?>></div></div></div></div>
        <div class="ph-cta__pic ph-cta__pic--r" aria-hidden="true"><div data-parallax="0.6"><div class="frame"><div class="media media--4x5"><img src="<?= e($ctaPics[1]['src']) ?>" alt="" loading="lazy"<?= img_pos($ctaPics[1]) ?>></div></div></div></div>
        <span class="eyebrow eyebrow--center">Commission us</span>
        <h2 class="display-l mt-3 mb-3" data-reveal="text">Have a story to <span class="italic gold">tell?</span></h2>
        <p class="lead-lux mx-auto mb-4" data-reveal="fade">Tell us about your day, your brand or your idea — we'd love to hear it.</p>
        <a href="contact.php" class="btn-lux btn-lux--solid"><span>Book a shoot</span><span class="arr"></span></a>
      </div>
    </section>
  </main>

  <div class="lightbox" aria-hidden="true" role="dialog" aria-label="Image viewer">
    <div class="lightbox__bar"><span class="label lb-count"></span><button class="lightbox__close" aria-label="Close">&times;</button></div>
    <div class="swiper"><div class="swiper-wrapper"></div><div class="swiper-button-prev"></div><div class="swiper-button-next"></div></div>
  </div>

<?php
$extraJs    = ['assets/vendor/swiper-bundle.min.js'];
$pageJs     = ['assets/js/photography.js'];
$exposeData = true;
require __DIR__ . '/includes/footer.php';
