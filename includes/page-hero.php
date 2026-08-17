<?php
/**
 * Shared hero band for the inner pages (about / products / contact).
 *
 * The text block alone left the opposite half of the band empty, which reads
 * as an unfinished page — especially in Arabic, where the text hugs the right
 * edge. It now sits beside a compact panel of the headline facts from $STATS,
 * so the band is balanced in both directions without inventing new content.
 *
 * Set before requiring:
 *   $HERO_EYEBROW, $HERO_TITLE, $HERO_TEXT, $HERO_CRUMB
 */
$HERO_EYEBROW = $HERO_EYEBROW ?? '';
$HERO_TITLE   = $HERO_TITLE   ?? '';
$HERO_TEXT    = $HERO_TEXT    ?? '';
$HERO_CRUMB   = $HERO_CRUMB   ?? '';
?>
<section class="page-hero">
  <div class="container page-hero__grid">
    <div class="page-hero__text">
      <?php if ($HERO_EYEBROW !== ''): ?>
        <span class="page-hero__eyebrow"><?= e($HERO_EYEBROW) ?></span>
      <?php endif; ?>
      <h1><?= e($HERO_TITLE) ?></h1>
      <?php if ($HERO_TEXT !== ''): ?>
        <p><?= e($HERO_TEXT) ?></p>
      <?php endif; ?>
      <?php if ($HERO_CRUMB !== ''): ?>
        <nav class="page-hero__crumbs" aria-label="Breadcrumb">
          <a href="index.php"><?= e(t('nav_home')) ?></a>
          <?= icon('chevron') ?><span><?= e($HERO_CRUMB) ?></span>
        </nav>
      <?php endif; ?>
    </div>

    <aside class="page-hero__facts">
      <?php foreach ($STATS as $st): ?>
        <div class="page-hero__fact">
          <b dir="ltr"><?= e($st['value']) ?></b>
          <span><?= e(tf($st['label'])) ?></span>
        </div>
      <?php endforeach; ?>
    </aside>
  </div>
</section>
