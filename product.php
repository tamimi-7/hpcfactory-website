<?php
require_once __DIR__ . '/includes/config.php';

$id = isset($_GET['id']) ? preg_replace('/[^a-z0-9\-]/', '', $_GET['id']) : '';
if ($id === '' || !isset($PRODUCTS[$id])) {
    // Unknown product → send back to the listing
    header('Location: products.php');
    exit;
}
$p = $PRODUCTS[$id];

$PAGE       = 'products';
$PAGE_TITLE = tf($p['name']) . ' — ' . tf(['en' => SITE_NAME_EN, 'ar' => SITE_NAME_AR]);
$PAGE_DESC  = tf($p['short']);
require __DIR__ . '/includes/header.php';
?>

<!-- ===================== BREADCRUMB ===================== -->
<div class="container">
  <nav class="crumbs" aria-label="Breadcrumb">
    <a href="index.php"><?= e(t('nav_home')) ?></a><?= icon('chevron') ?>
    <a href="products.php"><?= e(t('nav_products')) ?></a><?= icon('chevron') ?>
    <span class="sep"><?= e(tf($p['name'])) ?></span>
  </nav>
</div>

<!-- ===================== PRODUCT DETAIL ===================== -->
<section class="section" style="padding-top:18px">
  <div class="container pdetail">
    <div class="pdetail__media reveal">
      <div class="pdetail__frame">
        <?php if (!empty($p['image'])): ?>
          <img src="<?= e($p['image']) ?>" alt="<?= e(tf($p['name'])) ?>">
        <?php else: ?>
          <span class="pcard__icon"><?= icon($p['icon']) ?></span>
        <?php endif; ?>
      </div>
    </div>

    <div class="pdetail__info reveal" data-d="2">
      <span class="pdetail__tagline"><?= icon('cable', 'ic') ?><?= e(tf($p['tagline'])) ?></span>
      <h1><?= e(tf($p['name'])) ?></h1>
      <p class="pdetail__desc"><?= e(tf($p['description'])) ?></p>

      <?php if (!empty($p['highlights'])): ?>
        <ul class="highlights">
          <?php foreach ($p['highlights'] as $h): ?>
            <li><span class="tick"><?= icon('check') ?></span><span><?= e(tf($h)) ?></span></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <?php if (!empty($p['specs'])): ?>
        <div class="spec-block">
          <h2><span class="bar"></span><?= e(t('spec_heading')) ?></h2>
          <table class="spec-table">
            <tbody>
            <?php foreach ($p['specs'] as $row): ?>
              <tr>
                <th scope="row"><?= e(tf($row['label'])) ?></th>
                <td dir="auto"><?= e(tf($row['value'])) ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>

      <div class="product-cta">
        <div>
          <h3><?= e(t('product_cta_title')) ?></h3>
          <p><?= e(t('product_cta_text')) ?></p>
        </div>
        <a class="btn btn--primary btn--lg" href="contact.php"><?= e(t('get_a_quote')) ?><?= icon('arrow', 'btn-ic') ?></a>
      </div>

      <p style="margin-top:26px">
        <a href="products.php" class="pcard__link" style="color:var(--navy-700)"><?= icon('arrow-l') ?><?= e(t('back_to_products')) ?></a>
      </p>
    </div>
  </div>
</section>

<!-- ===================== RELATED PRODUCTS ===================== -->
<section class="section section--soft section--tight">
  <div class="container">
    <div class="sec-head sec-head--center reveal">
      <span class="eyebrow"><?= e(t('products_label')) ?></span>
      <h2 class="sec-title"><?= e(tf(['en' => 'Explore More Products', 'ar' => 'استعرض منتجات أخرى'])) ?></h2>
    </div>
    <div class="products-grid">
      <?php
      $related = array_filter($PRODUCTS, fn($x) => $x['id'] !== $id);
      $related = array_slice($related, 0, 3);
      $i = 1; foreach ($related as $rp): ?>
        <a class="pcard reveal" data-d="<?= $i ?>" href="product.php?id=<?= e($rp['id']) ?>">
          <div class="pcard__media">
            <span class="pcard__tag"><?= e(tf($rp['tagline'])) ?></span>
            <?php if (!empty($rp['image'])): ?>
              <img src="<?= e($rp['image']) ?>" alt="<?= e(tf($rp['name'])) ?>">
            <?php else: ?>
              <span class="pcard__icon"><?= icon($rp['icon']) ?></span>
            <?php endif; ?>
          </div>
          <div class="pcard__body">
            <h3><?= e(tf($rp['name'])) ?></h3>
            <p><?= e(tf($rp['short'])) ?></p>
            <span class="pcard__link"><?= e(t('view_details')) ?><?= icon('arrow') ?></span>
          </div>
        </a>
      <?php $i++; endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
