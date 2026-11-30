<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/enquiry.php';

/* ---------- Form submission (AJAX → JSON, plain POST → page with message) ---------- */
$values = array_fill_keys(ENQUIRY_FIELDS, '');
$errors = [];
$status = null;   // ['ok'|'bad', message]

$type = $_GET['type'] ?? '';
if (in_array($type, enquiry_flat_types(), true)) $values['project_type'] = $type;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $wantsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
    [$values, $errors] = enquiry_validate($_POST);

    if (($_POST['website'] ?? '') !== '') {
        // honeypot filled → bot. Pretend success, store nothing.
        $status = ['ok', 'Thank you — your enquiry has been received.'];
        $values = array_fill_keys(ENQUIRY_FIELDS, '');
    } elseif ($errors) {
        $status = ['bad', 'Please correct the highlighted fields.'];
    } else {
        $logged = enquiry_log($values, $CONFIG['enquiry_log']);
        $mailed = enquiry_mail($values, $CONFIG['mail']);
        if ($logged || $mailed) {
            $status = ['ok', 'Thank you — your enquiry has been received. We will reply within two working days.'];
            $values = array_fill_keys(ENQUIRY_FIELDS, '');
        } else {
            $status = ['bad', 'Sorry, the enquiry could not be sent. Please try again or email ' . $SITE['email'] . '.'];
        }
    }

    if ($wantsJson) {
        http_response_code($status[0] === 'ok' ? 200 : ($errors ? 422 : 500));
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $status[0] === 'ok', 'message' => $status[1], 'errors' => $errors], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

$page        = 'contact';
$title       = 'Contact — ' . $SITE['studioName'];
$description = 'Book a photoshoot — weddings, portraits, events and commercial photography.';
$opt         = enquiry_options();

/* small helpers for the form markup */
$fieldCls = fn($f) => isset($errors[$f]) ? ' has-error' : '';
$inputCls = fn($f) => isset($errors[$f]) ? ' class="is-invalid"' : '';
$val      = fn($f) => e($values[$f]);
$sel      = fn($f, $o) => $values[$f] === $o ? ' selected' : '';

require __DIR__ . '/includes/header.php';
?>
  <main>
    <section class="sp-hero sp-hero--contact">
      <div class="container-lux sp-hero__grid">
        <div class="sp-hero__copy">
          <span class="sp-hero__idx" data-reveal="fade">N° 04 <i></i> Contact</span>
          <h1 class="display-xl" data-reveal="text">Let's create something <span class="italic gold">extraordinary.</span></h1>
          <p class="lead-lux mt-4" data-reveal="fade">Tell us about your shoot — the date, the place and what you have in mind. We reply to every enquiry within two working days.</p>
          <a href="#inquiry" class="btn-lux btn-lux--solid mt-4" data-reveal="fade"><span>Start your enquiry</span><span class="arr"></span></a>
        </div>
        <figure class="sp-hero__media">
          <div class="frame"><div class="media media--4x5 wm" data-reveal="clip"><img src="assets/images/gallery/wedding/serene-south-asian-bridal-portrait.webp" alt="Bridal portrait by the window" fetchpriority="high" style="object-position:center 25%"></div></div>
          <figcaption class="label">The Bride — Wedding</figcaption>
        </figure>
      </div>
      <div class="container-lux"><div class="sp-hero__bar" data-reveal="fade"><span><b>N° 04</b> Contact</span><span>Reply within two working days</span><span><?= e($SITE['city']) ?></span><span class="sp-hero__scroll">Scroll <i></i></span></div></div>
    </section>
    <section class="section pt-0">
      <div class="container-lux contact-grid">
        <div class="contact-side">
          <dl class="contact-info" data-reveal="fade">
            <dt>Email</dt><dd><a href="mailto:<?= e($SITE['email']) ?>"><?= e($SITE['email']) ?></a></dd>
            <dt>Phone</dt><dd><a href="tel:<?= e(preg_replace('/\s+/', '', $SITE['phone'])) ?>"><?= e($SITE['phone']) ?></a></dd>
            <dt>Studio</dt><dd><?= e($SITE['city']) ?></dd>
          </dl>
          <div class="next-steps" data-reveal="fade">
            <span class="eyebrow">What happens next</span>
            <ol>
              <li><b>01</b><div><h4>We read every word</h4><p>Your enquiry comes straight to the photographer, not a sales desk.</p></div></li>
              <li><b>02</b><div><h4>A short call</h4><p>We talk through your date, place, people and the feeling you want.</p></div></li>
              <li><b>03</b><div><h4>Your tailored quote</h4><p>Availability, coverage and a clear quote — no surprises later.</p></div></li>
            </ol>
          </div>
        </div>
        <form class="form-lux form-card noir" id="inquiry" method="post" action="contact.php" novalidate>
          <div class="form-card__head"><span class="eyebrow">Enquiry</span><h2 class="display-s mt-2">Tell us about your <span class="italic gold">story.</span></h2></div>
          <div class="row g-0 column-gap-4">
            <div class="col-md field<?= $fieldCls('name') ?>"><label for="f-name">Full Name <span class="req">*</span></label><input id="f-name" name="name" autocomplete="name" required minlength="2" maxlength="120" value="<?= $val('name') ?>"<?= $inputCls('name') ?>><div class="err">Please enter your full name.</div></div>
            <div class="col-md field<?= $fieldCls('email') ?>"><label for="f-email">Email <span class="req">*</span></label><input id="f-email" name="email" type="email" autocomplete="email" required value="<?= $val('email') ?>"<?= $inputCls('email') ?>><div class="err">Please enter a valid email address.</div></div>
          </div>
          <div class="row g-0 column-gap-4">
            <div class="col-md field<?= $fieldCls('phone') ?>"><label for="f-phone">Phone <span class="req">*</span></label><input id="f-phone" name="phone" type="tel" autocomplete="tel" required pattern="^[+]?[0-9\s\-()]{8,16}$" value="<?= $val('phone') ?>"<?= $inputCls('phone') ?>><div class="err">Please enter a valid phone number.</div></div>
            <div class="col-md field<?= $fieldCls('company') ?>"><label for="f-company">Company</label><input id="f-company" name="company" autocomplete="organization" maxlength="160" value="<?= $val('company') ?>"></div>
          </div>
          <div class="row g-0 column-gap-4">
            <div class="col-md field<?= $fieldCls('project_type') ?>"><label for="f-type">Service <span class="req">*</span></label>
              <select id="f-type" name="project_type" required<?= $inputCls('project_type') ?>>
                <option value="">Select…</option>
<?php foreach ($opt['project_type'] as $group => $items): ?>
<?php if ($group !== ''): ?>
                <optgroup label="<?= e($group) ?>">
<?php endif; ?>
<?php foreach ($items as $o): ?>
                  <option<?= $sel('project_type', $o) ?>><?= e($o) ?></option>
<?php endforeach; ?>
<?php if ($group !== ''): ?>
                </optgroup>
<?php endif; ?>
<?php endforeach; ?>
              </select><div class="err">Please choose a service.</div></div>
            <div class="col-md field<?= $fieldCls('budget') ?>"><label for="f-budget">Estimated Budget <span class="req">*</span></label>
              <select id="f-budget" name="budget" required<?= $inputCls('budget') ?>>
                <option value="">Select…</option>
<?php foreach ($opt['budget'] as $o): ?>
                <option<?= $sel('budget', $o) ?>><?= e($o) ?></option>
<?php endforeach; ?>
              </select><div class="err">Please choose a budget range.</div></div>
          </div>
          <div class="field<?= $fieldCls('timeline') ?>"><label for="f-timeline">When is the shoot? <span class="req">*</span></label>
            <select id="f-timeline" name="timeline" required<?= $inputCls('timeline') ?>>
              <option value="">Select…</option>
<?php foreach ($opt['timeline'] as $o): ?>
              <option<?= $sel('timeline', $o) ?>><?= e($o) ?></option>
<?php endforeach; ?>
            </select><div class="err">Please choose a timeline.</div></div>
          <div class="field<?= $fieldCls('details') ?>"><label for="f-details">Project Details <span class="req">*</span></label><textarea id="f-details" name="details" required minlength="20" maxlength="5000" placeholder="Date, location, number of people / products, references…"<?= $inputCls('details') ?>><?= $val('details') ?></textarea><div class="err">Please share a few details (at least 20 characters).</div></div>
          <input type="text" name="website" class="sr-only" tabindex="-1" autocomplete="off" aria-hidden="true">
          <button type="submit" class="btn-lux btn-lux--solid"><span>Send enquiry</span><span class="arr"></span></button>
          <div class="form-status<?= $status ? ' show ' . $status[0] : '' ?>" role="status" aria-live="polite"><?= $status ? e($status[1]) : '' ?></div>
        </form>
      </div>
    </section>
  </main>

<?php
$pageJs = ['assets/js/contact.js'];
require __DIR__ . '/includes/footer.php';
