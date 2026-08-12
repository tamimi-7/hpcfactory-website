<?php
/**
 * certifications.php
 * Shared certifications block — the factory's three ISO management-system
 * certificates (shown as the real documents) plus the product standards
 * our cables are built to. Included by index.php and about.php.
 */
?>
<section class="section section--soft" id="certifications">
  <div class="container">
    <div class="sec-head sec-head--center reveal">
      <span class="eyebrow"><?= e(t('certs_label')) ?></span>
      <h2 class="sec-title"><?= e(t('certs_title')) ?></h2>
      <p class="sec-sub"><?= e(t('certs_subtitle')) ?></p>
    </div>

    <div class="cert-grid">
      <?php $i = 1; foreach ($CERTIFICATES as $c):
        $pdf = 'assets/certificates/' . $c['file'] . '.pdf';
        $jpg = 'assets/certificates/' . $c['file'] . '.jpg';
        $alt = tf($c['name']) . ' — ' . $c['code'];
      ?>
        <article class="certcard reveal" data-d="<?= $i ?>">
          <a class="certcard__doc" href="<?= e($pdf) ?>" target="_blank" rel="noopener"
             aria-label="<?= e(t('cert_view')) ?>: <?= e($alt) ?>">
            <img src="<?= e($jpg) ?>" alt="<?= e($alt) ?>" loading="lazy" width="800" height="1131">
            <span class="certcard__open"><?= icon('arrow', 'ic') ?></span>
          </a>
          <div class="certcard__body">
            <div class="certcard__head">
              <h3 dir="ltr"><?= e($c['code']) ?></h3>
              <span class="certcard__state"><i></i><?= e(t('cert_valid')) ?></span>
            </div>
            <p class="certcard__name"><?= tf($c['name']) ?></p>
            <p class="certcard__text"><?= e(tf($c['text'])) ?></p>
            <dl class="certcard__meta">
              <div>
                <dt><?= e(t('cert_number')) ?></dt>
                <dd dir="ltr"><?= e($c['number']) ?></dd>
              </div>
              <div>
                <dt><?= e(t('cert_valid_until')) ?></dt>
                <dd dir="ltr"><?= e($c['expiry']) ?></dd>
              </div>
            </dl>
            <a class="certcard__link" href="<?= e($pdf) ?>" target="_blank" rel="noopener">
              <?= e(t('cert_view')) ?><?= icon('arrow', 'btn-ic') ?>
            </a>
          </div>
        </article>
      <?php $i++; endforeach; ?>
    </div>

    <div class="cert-facts reveal">
      <div class="cert-fact">
        <dt><?= e(t('cert_issued_by')) ?></dt>
        <dd><?= e(CERT_ISSUER) ?></dd>
      </div>
      <div class="cert-fact">
        <dt><?= e(t('cert_accredited')) ?></dt>
        <dd><?= e(CERT_ACCREDITOR) ?></dd>
      </div>
      <div class="cert-fact">
        <dt><?= e(t('cert_scope')) ?></dt>
        <dd><?= e(t('cert_scope_val')) ?></dd>
      </div>
    </div>

    <div class="std-strip reveal">
      <span class="std-strip__label"><?= e(t('std_label')) ?></span>
      <ul>
        <?php foreach ($STANDARDS as $s): ?>
          <li><b dir="ltr"><?= e($s['code']) ?></b><span><?= e(tf($s['name'])) ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>
