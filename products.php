<?php
require_once __DIR__ . '/includes/config.php';
$PAGE       = 'products';
$PAGE_TITLE = t('nav_products') . ' — ' . tf(['en' => SITE_NAME_EN, 'ar' => SITE_NAME_AR]);
require __DIR__ . '/includes/header.php';
?>

<!-- ===================== PAGE HERO ===================== -->
<?php
$HERO_EYEBROW = t('products_label');
$HERO_TITLE   = t('products_title');
$HERO_TEXT    = t('products_subtitle');
$HERO_CRUMB   = t('nav_products');
require __DIR__ . '/includes/page-hero.php';
?>

<!-- ===================== PRODUCTS GRID ===================== -->
<section class="section">
  <div class="container">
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
  </div>
</section>

<?php if ($cat_mb = catalogue_mb()): ?>
<!-- ===================== CATALOGUE DOWNLOAD ===================== -->
<section class="section section--tight" id="catalogue">
  <div class="container">
    <div class="catalogue reveal">
      <a class="catalogue__cover" href="<?= e(asset(CATALOGUE_PDF)) ?>" target="_blank" rel="noopener" tabindex="-1" aria-hidden="true">
        <picture>
          <source srcset="<?= e(asset('assets/catalogue/cover.webp')) ?>" type="image/webp">
          <img src="<?= e(asset('assets/catalogue/cover.jpg')) ?>" alt="" width="640" height="905" loading="lazy">
        </picture>
      </a>
      <div class="catalogue__text">
        <span class="eyebrow"><?= e(t('cat_label')) ?></span>
        <h2><?= e(t('cat_title')) ?></h2>
        <p><?= e(t('cat_text')) ?></p>
        <div class="catalogue__actions">
          <a class="btn btn--primary btn--lg" href="<?= e(asset(CATALOGUE_PDF)) ?>" target="_blank" rel="noopener"><?= e(t('cat_button')) ?><?= icon('download', 'btn-ic ic-down') ?></a>
          <span class="catalogue__meta">PDF · <bdi><?= CATALOGUE_PAGES ?></bdi> <?= e(t('cat_pages')) ?> · <bdi><?= $cat_mb ?> MB</bdi></span>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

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
