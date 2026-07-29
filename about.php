<?php
require_once __DIR__ . '/includes/config.php';
$PAGE       = 'about';
$PAGE_TITLE = t('nav_about') . ' — ' . tf(['en' => SITE_NAME_EN, 'ar' => SITE_NAME_AR]);
require __DIR__ . '/includes/header.php';
?>

<!-- ===================== PAGE HERO ===================== -->
<section class="page-hero">
  <div class="container">
    <span class="page-hero__eyebrow"><?= e(t('about_label')) ?></span>
    <h1><?= e(t('about_title')) ?></h1>
    <p><?= e(t('who_text')) ?></p>
    <nav class="page-hero__crumbs" aria-label="Breadcrumb">
      <a href="index.php"><?= e(t('nav_home')) ?></a>
      <?= icon('chevron') ?><span><?= e(t('nav_about')) ?></span>
    </nav>
  </div>
</section>

<!-- ===================== ABOUT SPLIT ===================== -->
<section class="section">
  <div class="container split">
    <div class="split__content reveal">
      <span class="eyebrow"><?= e(t('who_label')) ?></span>
      <h2 class="sec-title"><?= e(t('who_title')) ?></h2>
      <p class="lead"><?= e(t('about_p1')) ?></p>
      <p style="color:var(--muted);margin-top:14px"><?= e(t('about_p2')) ?></p>
      <ul class="feature-list">
        <li><span class="tick"><?= icon('check') ?></span><span><b><?= e(tf(['en' => 'Compliant with Saudi, IEC & British standards', 'ar' => 'مطابقة للمواصفات السعودية والعالمية والبريطانية'])) ?></b></span></li>
        <li><span class="tick"><?= icon('check') ?></span><span><b><?= e(tf(['en' => 'Reliable cables for power transmission & distribution', 'ar' => 'كابلات موثوقة لنقل وتوزيع الطاقة'])) ?></b></span></li>
        <li><span class="tick"><?= icon('check') ?></span><span><b><?= e(tf(['en' => 'Modern testing & measurement equipment', 'ar' => 'معدات اختبار وقياس حديثة'])) ?></b></span></li>
      </ul>
      <div class="split__actions">
        <a class="btn btn--dark" href="products.php"><?= e(t('hero_cta1')) ?><?= icon('arrow', 'btn-ic') ?></a>
        <a class="btn btn--outline" href="contact.php"><?= e(t('nav_contact')) ?></a>
      </div>
    </div>
    <div class="split__media reveal" data-d="2">
      <div class="media-frame media-frame--photo">
        <img src="assets/images/facility/wire-drawing-line.jpg" alt="<?= e(tf(['en' => 'Wire drawing line inside the factory', 'ar' => 'خط سحب الأسلاك داخل المصنع'])) ?>">
      </div>
      <div class="split__badge"><b>KSA</b><span><?= e(tf(['en' => 'Made in Riyadh', 'ar' => 'صناعة الرياض'])) ?></span></div>
    </div>
  </div>
</section>

<!-- ===================== FACILITY GALLERY ===================== -->
<section class="section section--tight">
  <div class="container">
    <div class="sec-head sec-head--center reveal">
      <span class="eyebrow"><?= e(t('gallery_label')) ?></span>
      <h2 class="sec-title"><?= e(t('gallery_title')) ?></h2>
      <p class="sec-sub"><?= e(t('gallery_subtitle')) ?></p>
    </div>
    <?php
    $GALLERY = [
        ['img' => 'factory-panorama.jpg', 'cap' => ['en' => 'The production hall',            'ar' => 'صالة الإنتاج']],
        ['img' => 'wire-drawing-line.jpg','cap' => ['en' => 'Copper wire drawing line',       'ar' => 'خط سحب أسلاك النحاس']],
        ['img' => 'stranding-rack.jpg',   'cap' => ['en' => 'Stranding & bunching equipment', 'ar' => 'معدات الجدل والضفر']],
        ['img' => 'quality-control.jpg',  'cap' => ['en' => 'Process & quality control',      'ar' => 'ضبط العمليات والجودة']],
        ['img' => 'wire-spools.jpg',      'cap' => ['en' => 'Finished wire on spools',        'ar' => 'أسلاك جاهزة على البكرات']],
        ['img' => 'winding-machine.jpg',  'cap' => ['en' => 'Winding & take-up machinery',    'ar' => 'آلات اللف والسحب']],
    ];
    ?>
    <div class="gallery-grid reveal" data-d="2">
      <?php foreach ($GALLERY as $g): ?>
        <figure>
          <img src="assets/images/facility/<?= e($g['img']) ?>" alt="<?= e(tf($g['cap'])) ?>" loading="lazy">
          <figcaption><?= e(tf($g['cap'])) ?></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== VISION / MISSION ===================== -->
<section class="section section--soft">
  <div class="container">
    <div class="sec-head sec-head--center reveal">
      <span class="eyebrow"><?= e(tf(['en' => 'Vision & Mission', 'ar' => 'الرؤية والرسالة'])) ?></span>
      <h2 class="sec-title"><?= e(tf(['en' => 'Driven by Purpose', 'ar' => 'نعمل برؤية وهدف'])) ?></h2>
    </div>
    <div class="vm-grid">
      <div class="vm-card vm-card--dark reveal">
        <div class="vm-card__icon"><?= icon('bolt') ?></div>
        <h3><?= e(t('vision_label')) ?></h3>
        <p><?= e(t('vision_text')) ?></p>
      </div>
      <div class="vm-card reveal" data-d="2">
        <div class="vm-card__icon"><?= icon('badge') ?></div>
        <h3><?= e(t('mission_label')) ?></h3>
        <p><?= e(t('mission_text')) ?></p>
      </div>
    </div>
  </div>
</section>

<!-- ===================== WHY US ===================== -->
<section class="section">
  <div class="container">
    <div class="sec-head sec-head--center reveal">
      <span class="eyebrow"><?= e(t('why_label')) ?></span>
      <h2 class="sec-title"><?= e(t('why_title')) ?></h2>
      <p class="sec-sub"><?= e(t('why_subtitle')) ?></p>
    </div>
    <div class="features-grid">
      <?php $i = 1; foreach ($FEATURES as $f): ?>
        <div class="feature reveal" data-d="<?= $i ?>">
          <div class="feature__icon"><?= icon($f['icon']) ?></div>
          <h3><?= e(tf($f['title'])) ?></h3>
          <p><?= e(tf($f['text'])) ?></p>
        </div>
      <?php $i++; endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== CERTIFICATIONS ===================== -->
<section class="section section--soft" id="certifications">
  <div class="container">
    <div class="sec-head sec-head--center reveal">
      <span class="eyebrow"><?= e(t('certs_label')) ?></span>
      <h2 class="sec-title"><?= e(t('certs_title')) ?></h2>
      <p class="sec-sub"><?= e(t('certs_subtitle')) ?></p>
    </div>
    <div class="certs">
      <?php $i = 1; foreach ($CERTS as $c): ?>
        <div class="cert reveal" data-d="<?= $i ?>">
          <div class="cert__badge"><span><?= e($c['code']) ?></span></div>
          <h3><?= e($c['code']) ?></h3>
          <p><?= e(tf($c['name'])) ?></p>
        </div>
      <?php $i++; endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== CTA ===================== -->
<section class="section section--tight">
  <div class="container">
    <div class="cta-band reveal">
      <div class="cta-band__text">
        <h2><?= e(t('cta_title')) ?></h2>
        <p><?= e(t('cta_text')) ?></p>
      </div>
      <a class="btn btn--primary btn--lg" href="contact.php"><?= e(t('cta_button')) ?><?= icon('arrow', 'btn-ic') ?></a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
