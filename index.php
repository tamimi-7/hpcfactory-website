<?php
require_once __DIR__ . '/includes/config.php';
$PAGE       = 'home';
$BODY_CLASS = 'has-intro';
$PAGE_TITLE = tf(['en' => SITE_NAME_EN, 'ar' => SITE_NAME_AR]) . ' — ' . t('site_tagline');
require __DIR__ . '/includes/header.php';
?>

<!-- ===================== CINEMATIC INTRO (scroll-zoom) ===================== -->
<section class="intro" id="intro" aria-label="<?= e(tf(['en' => 'Introduction', 'ar' => 'مقدمة'])) ?>">
  <div class="intro__stage">
    <div class="intro__img-wrap">
      <img class="intro__img" src="assets/images/facility/factory-panorama.jpg" alt="" aria-hidden="true">
    </div>
    <div class="intro__veil"></div>
    <div class="intro__content">
      <span class="intro__kicker"><?= e(t('hero_badge')) ?></span>
      <h2 class="intro__title"><?= e(tf(['en' => 'High Pressure', 'ar' => 'كابلات'])) ?> <span class="g"><?= e(tf(['en' => 'Cables', 'ar' => 'الضغط العالي'])) ?></span></h2>
      <p class="intro__sub"><?= e(tf(['en' => 'High Pressure Cables Factory — engineering reliable, safe cables and wires to Saudi, IEC and British standards.', 'ar' => 'مصنع كابلات الضغط العالي — نصنع كابلات وأسلاكاً موثوقة وآمنة وفق المواصفات السعودية والعالمية والبريطانية.'])) ?></p>
    </div>
    <div class="intro__cue" aria-hidden="true">
      <span class="intro__mouse"></span>
      <span><?= e(tf(['en' => 'Scroll', 'ar' => 'اسحب للأسفل'])) ?></span>
    </div>
  </div>
</section>

<!-- ===================== HERO ===================== -->
<section class="hero">
  <div class="container hero__inner">
    <div class="hero__copy reveal">
      <span class="hero__badge"><span class="dot"></span><?= e(t('hero_badge')) ?></span>
      <h1><?= t('hero_title') ?></h1>
      <p class="hero__sub"><?= e(t('hero_subtitle')) ?></p>
      <div class="hero__cta">
        <a class="btn btn--primary btn--lg" href="products.php"><?= e(t('hero_cta1')) ?><?= icon('arrow', 'btn-ic') ?></a>
        <a class="btn btn--ghost btn--lg" href="about.php"><?= e(t('hero_cta2')) ?></a>
      </div>
      <div class="hero__trust">
        <span><?= icon('check', 'ic') ?>ISO &amp; SASO</span>
        <span><?= icon('check', 'ic') ?>IEC 60228</span>
        <span><?= icon('check', 'ic') ?>BS 6004</span>
        <span><?= icon('check', 'ic') ?><?= e(tf(['en' => 'Vision 2030', 'ar' => 'رؤية 2030'])) ?></span>
      </div>
    </div>

    <div class="hero__art reveal" data-d="2">
      <div class="hero__card hero__card--photo">
        <img src="assets/images/facility/team-operations.jpg" alt="<?= e(tf(['en' => 'Our team operating the production line', 'ar' => 'فريقنا يشغّل خط الإنتاج'])) ?>">
        <div class="hero__card-cap">
          <strong><?= e(tf(['en' => 'Inside Our Riyadh Facility', 'ar' => 'داخل منشأتنا في الرياض'])) ?></strong>
          <span dir="ltr">HPC</span>
        </div>
      </div>
      <div class="hero__float hero__float--tl">
        <span class="fic"><?= icon('badge') ?></span>
        <span><b>ISO</b><small><?= e(tf(['en' => 'Certified Quality', 'ar' => 'جودة معتمدة'])) ?></small></span>
      </div>
      <div class="hero__float hero__float--br">
        <span class="fic"><?= icon('shield') ?></span>
        <span><b><?= e(tf(['en' => 'Safe', 'ar' => 'آمن'])) ?></b><small><?= e(tf(['en' => 'Transmission & Distribution', 'ar' => 'نقل وتوزيع'])) ?></small></span>
      </div>
    </div>
  </div>
</section>

<!-- ===================== STATS ===================== -->
<div class="container">
  <div class="stats">
    <div class="stats__grid reveal">
      <?php foreach ($STATS as $s): ?>
        <div class="stat">
          <div class="stat__value"><?= e($s['value']) ?></div>
          <div class="stat__label"><?= e(tf($s['label'])) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- ===================== WHO WE ARE ===================== -->
<section class="section" id="about">
  <div class="container split">
    <div class="split__content reveal">
      <span class="eyebrow"><?= e(t('who_label')) ?></span>
      <h2 class="sec-title"><?= e(t('who_title')) ?></h2>
      <p class="lead"><?= e(t('who_text')) ?></p>
      <ul class="feature-list">
        <li><span class="tick"><?= icon('check') ?></span><span><b><?= e(tf(['en' => 'Latest equipment & technologies', 'ar' => 'أحدث المعدات والتقنيات'])) ?></b></span></li>
        <li><span class="tick"><?= icon('check') ?></span><span><b><?= e(tf(['en' => 'ISO & SASO certified', 'ar' => 'معتمد من الأيزو والساسو'])) ?></b></span></li>
        <li><span class="tick"><?= icon('check') ?></span><span><b><?= e(tf(['en' => 'High-quality, durable products', 'ar' => 'منتجات عالية الجودة ومتينة'])) ?></b></span></li>
      </ul>
      <div class="split__actions">
        <a class="btn btn--dark" href="about.php"><?= e(t('learn_more')) ?><?= icon('arrow', 'btn-ic') ?></a>
        <a class="btn btn--outline" href="contact.php"><?= e(t('nav_contact')) ?></a>
      </div>
    </div>
    <div class="split__media reveal" data-d="2">
      <div class="media-frame media-frame--photo">
        <img src="assets/images/facility/factory-floor.jpg" alt="<?= e(tf(['en' => 'Production floor at High Pressure Cables Factory', 'ar' => 'صالة الإنتاج في مصنع كابلات الضغط العالي'])) ?>">
      </div>
      <div class="split__badge"><b>ISO</b><span><?= e(tf(['en' => '& SASO Certified', 'ar' => 'ومعتمد من الساسو'])) ?></span></div>
    </div>
  </div>
</section>

<!-- ===================== FACTORY VIDEO ===================== -->
<section class="section section--tight" id="factory-video">
  <div class="container">
    <div class="sec-head sec-head--center reveal">
      <span class="eyebrow"><?= e(t('video_label')) ?></span>
      <h2 class="sec-title"><?= e(t('video_title')) ?></h2>
      <p class="sec-sub"><?= e(t('video_subtitle')) ?></p>
    </div>
    <div class="video-frame reveal" data-d="2">
      <video controls playsinline preload="metadata" poster="assets/images/facility/factory-panorama.jpg">
        <source src="assets/media/factory.mp4" type="video/mp4">
      </video>
    </div>
    <p class="video-frame__cap reveal" data-d="3"><?= icon('pin', 'ic') ?><?= e(t('video_caption')) ?></p>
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

<!-- ===================== WHY US / FEATURES ===================== -->
<section class="section" id="why">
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

<!-- ===================== PRODUCTS ===================== -->
<section class="section section--soft" id="products">
  <div class="container">
    <div class="sec-head sec-head--center reveal">
      <span class="eyebrow"><?= e(t('products_label')) ?></span>
      <h2 class="sec-title"><?= e(t('products_title')) ?></h2>
      <p class="sec-sub"><?= e(t('products_subtitle')) ?></p>
    </div>
    <div class="products-grid">
      <?php $i = 1; foreach ($PRODUCTS as $p): ?>
        <a class="pcard reveal" data-d="<?= (($i - 1) % 3) + 1 ?>" href="product.php?id=<?= e($p['id']) ?>">
          <div class="pcard__media">
            <span class="pcard__tag"><?= e(tf($p['tagline'])) ?></span>
            <?php if (!empty($p['image'])): ?>
              <img src="<?= e($p['image']) ?>" alt="<?= e(tf($p['name'])) ?>">
            <?php else: ?>
              <span class="pcard__icon"><?= icon($p['icon']) ?></span>
            <?php endif; ?>
          </div>
          <div class="pcard__body">
            <h3><?= e(tf($p['name'])) ?></h3>
            <p><?= e(tf($p['short'])) ?></p>
            <span class="pcard__link"><?= e(t('view_details')) ?><?= icon('arrow') ?></span>
          </div>
        </a>
      <?php $i++; endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:46px" class="reveal">
      <a class="btn btn--primary btn--lg" href="products.php"><?= e(t('products_view_all')) ?><?= icon('arrow', 'btn-ic') ?></a>
    </div>
  </div>
</section>

<!-- ===================== CERTIFICATIONS ===================== -->
<section class="section" id="certifications">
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

<!-- ===================== CTA BAND ===================== -->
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
