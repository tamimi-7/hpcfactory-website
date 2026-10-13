</main>

<!-- ===== Footer ===== -->
<footer class="footer">
    <div class="container footer__grid">
        <div class="footer__col footer__col--about">
            <a class="brand brand--footer" href="index.php" aria-label="<?= e(tf(['en' => SITE_NAME_EN, 'ar' => SITE_NAME_AR])) ?>">
                <img class="brand__logo" src="assets/images/logo.jpg" alt="<?= e(tf(['en' => SITE_NAME_EN, 'ar' => SITE_NAME_AR])) ?>">
            </a>
            <p class="footer__about"><?= e(t('footer_about')) ?></p>
        </div>

        <div class="footer__col">
            <h4 class="footer__title"><?= e(t('footer_links')) ?></h4>
            <ul class="footer__links">
                <li><a href="index.php"><?= e(t('nav_home')) ?></a></li>
                <li><a href="about.php"><?= e(t('nav_about')) ?></a></li>
                <li><a href="products.php"><?= e(t('nav_products')) ?></a></li>
                <?php if (catalogue_mb()): ?>
                <li><a href="<?= e(asset(CATALOGUE_PDF)) ?>" target="_blank" rel="noopener"><?= e(t('cat_link')) ?></a></li>
                <?php endif; ?>
                <li><a href="index.php#certifications"><?= e(t('nav_certs')) ?></a></li>
                <li><a href="contact.php"><?= e(t('nav_contact')) ?></a></li>
            </ul>
        </div>

        <div class="footer__col">
            <h4 class="footer__title"><?= e(t('footer_products')) ?></h4>
            <ul class="footer__links">
                <?php foreach (array_slice($PRODUCTS, 0, 5) as $p): ?>
                    <li><a href="product.php?id=<?= e($p['id']) ?>"><?= e(tf($p['name'])) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="footer__col">
            <h4 class="footer__title"><?= e(t('footer_contact')) ?></h4>
            <ul class="footer__contact">
                <li><?= icon('phone', 'ic') ?><a href="tel:+<?= e(CONTACT_PHONE_INTL) ?>" dir="ltr"><?= e(CONTACT_PHONE) ?></a></li>
                <li><?= icon('mail', 'ic') ?><a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></li>
            </ul>
        </div>
    </div>

    <div class="footer__bar">
        <div class="container footer__bar-inner">
            <p>&copy; <?= date('Y') ?> <?= e(tf(['en' => SITE_NAME_EN, 'ar' => SITE_NAME_AR])) ?> <?= e(t('all_rights')) ?></p>
            <p class="footer__made"><?= e(t('footer_made')) ?></p>
        </div>
    </div>
</footer>

<button class="to-top" id="toTop" aria-label="Back to top"><?= icon('chevron', 'to-top__ic') ?></button>

<script src="<?= e(asset('assets/js/main.js')) ?>"></script>
</body>
</html>
