<?php
require_once __DIR__ . '/includes/config.php';

$PAGE       = 'contact';
$PAGE_TITLE = t('nav_contact') . ' — ' . tf(['en' => SITE_NAME_EN, 'ar' => SITE_NAME_AR]);

$error = '';
$old   = ['name' => '', 'email' => '', 'phone' => '', 'subject' => '', 'message' => ''];

/* ---------- Handle form submission (POST → validate → store → redirect) ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) {
        $old[$k] = trim($_POST[$k] ?? '');
    }
    // Honeypot anti-spam: real users leave this empty
    $hp = trim($_POST['website'] ?? '');

    $validEmail = filter_var($old['email'], FILTER_VALIDATE_EMAIL);

    // Timing check: the form page records when it was shown (see below the
    // POST block). Spam bots post straight to this URL in bursts with no
    // session, or within a second of loading the page; a person cannot.
    $shownAt  = (int)($_SESSION['contact_form_shown'] ?? 0);
    $lastSent = (int)($_SESSION['contact_last_sent'] ?? 0);

    if ($hp !== '') {
        // silently treat spam as "success"
        header('Location: contact.php?sent=1');
        exit;
    }

    if ($shownAt === 0 || time() - $shownAt < 3) {
        // No record of the form being shown (bot, or the session expired while
        // the page sat open). A person just presses Send again: the values are kept.
        $error = tf(['en' => 'Please press Send again to confirm your message.',
                     'ar' => 'فضلاً اضغط «إرسال» مرة أخرى لتأكيد رسالتك.']);
    } elseif ($old['name'] === '' || !$validEmail || $old['message'] === '') {
        $error = t('form_required');
    } elseif ($lastSent && time() - $lastSent < 30) {
        // Same visitor again within 30 s: a double click or a bot burst. The
        // first copy is already stored, so report success without a duplicate.
        header('Location: contact.php?sent=1');
        exit;
    } else {
        $_SESSION['contact_last_sent'] = time();
        // Build a record
        $record = sprintf(
            "[%s]\nName: %s\nEmail: %s\nPhone: %s\nSubject: %s\nMessage: %s\n%s\n",
            date('Y-m-d H:i:s'),
            $old['name'], $old['email'], $old['phone'],
            $old['subject'], $old['message'],
            str_repeat('-', 48)
        );

        // 1) Always persist to a log file so nothing is lost
        $dir = __DIR__ . '/data';
        if (!is_dir($dir)) { @mkdir($dir, 0775, true); }
        @file_put_contents($dir . '/messages.log', $record, FILE_APPEND | LOCK_EX);

        // 2) Best-effort email (works when the server has mail configured)
        $to      = CONTACT_EMAIL;
        // Line breaks in a mail subject would start new headers: flatten them
        $oneLine = preg_replace('/[\r\n]+/', ' ', $old['subject']);
        $subject = 'Website enquiry: ' . ($oneLine !== '' ? $oneLine : 'New message');
        $body    = "New enquiry from the website\n\n"
                 . "Name: {$old['name']}\nEmail: {$old['email']}\nPhone: {$old['phone']}\n\n"
                 . "Message:\n{$old['message']}\n";
        $headers = "From: website@hpcfactory.com\r\n"
                 . "Reply-To: {$old['email']}\r\n"
                 . "Content-Type: text/plain; charset=UTF-8\r\n";
        if (function_exists('mail')) { @mail($to, $subject, $body, $headers); }

        header('Location: contact.php?sent=1');
        exit;
    }
}

$sent = isset($_GET['sent']) && $_GET['sent'] === '1';
// Remember when the form was shown, for the timing check above
$_SESSION['contact_form_shown'] = time();
require __DIR__ . '/includes/header.php';
?>

<!-- ===================== PAGE HERO ===================== -->
<?php
$HERO_EYEBROW = t('contact_label');
$HERO_TITLE   = t('contact_title');
$HERO_TEXT    = t('contact_subtitle');
$HERO_CRUMB   = t('nav_contact');
require __DIR__ . '/includes/page-hero.php';
?>

<!-- ===================== CONTACT ===================== -->
<section class="section">
  <div class="container contact-grid">

    <!-- info card -->
    <aside class="contact-info reveal">
      <h2><?= e(t('contact_info_title')) ?></h2>
      <p class="contact-info__sub"><?= e(t('contact_subtitle')) ?></p>
      <div class="contact-info__list">
        <div class="cinfo">
          <span class="cinfo__ic"><?= icon('phone') ?></span>
          <span><b><?= e(t('contact_phone')) ?></b><a href="tel:+<?= e(CONTACT_PHONE_INTL) ?>" dir="ltr"><?= e(CONTACT_PHONE) ?></a></span>
        </div>
        <div class="cinfo">
          <span class="cinfo__ic"><?= icon('mail') ?></span>
          <span><b><?= e(t('contact_email')) ?></b><a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></span>
        </div>
        <div class="cinfo">
          <span class="cinfo__ic"><?= icon('clock') ?></span>
          <span><b><?= e(t('contact_hours')) ?></b><span><?= e(t('contact_hours_val')) ?></span></span>
        </div>
      </div>
    </aside>

    <!-- form -->
    <div class="contact-form reveal" data-d="2">
      <?php if ($sent): ?>
        <div class="alert alert--ok"><?= icon('check') ?><span><?= e(t('form_success')) ?></span></div>
      <?php elseif ($error): ?>
        <div class="alert alert--err"><?= icon('close') ?><span><?= e($error) ?></span></div>
      <?php endif; ?>

      <form id="contactForm" method="post" action="contact.php" novalidate>
        <div class="form-row">
          <div class="field">
            <label for="name"><?= e(t('form_name')) ?> <span class="req">*</span></label>
            <input type="text" id="name" name="name" required value="<?= e($old['name']) ?>" placeholder="<?= e(t('form_name')) ?>">
          </div>
          <div class="field">
            <label for="email"><?= e(t('form_email')) ?> <span class="req">*</span></label>
            <input type="email" id="email" name="email" required value="<?= e($old['email']) ?>" placeholder="name@email.com" dir="ltr">
          </div>
        </div>
        <div class="form-row">
          <div class="field">
            <label for="phone"><?= e(t('form_phone')) ?></label>
            <input type="tel" id="phone" name="phone" value="<?= e($old['phone']) ?>" placeholder="+966 5x xxx xxxx" dir="ltr">
          </div>
          <div class="field">
            <label for="subject"><?= e(t('form_subject')) ?></label>
            <input type="text" id="subject" name="subject" value="<?= e($old['subject']) ?>" placeholder="<?= e(t('form_subject')) ?>">
          </div>
        </div>
        <div class="field">
          <label for="message"><?= e(t('form_message')) ?> <span class="req">*</span></label>
          <textarea id="message" name="message" required placeholder="<?= e(t('form_message')) ?>"><?= e($old['message']) ?></textarea>
        </div>
        <!-- Honeypot (hidden from users).
             NOT left:-9999px — in RTL that sits 9999px past the inline start and
             inflates the root scroll width to ~11000px. Clip-based hiding costs
             no layout in either direction. -->
        <div class="visually-hidden" aria-hidden="true">
          <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
        </div>
        <button type="submit" class="btn btn--primary btn--lg btn--block"><?= e(t('form_send')) ?><?= icon('send', 'btn-ic') ?></button>
        <p class="form-note"><?= icon('check', 'ic') ?><?= e(tf(['en' => 'We typically reply within one business day.', 'ar' => 'نرد عادةً خلال يوم عمل واحد.'])) ?></p>
      </form>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
