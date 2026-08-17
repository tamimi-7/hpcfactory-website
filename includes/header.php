<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/icons.php';

$PAGE       = $PAGE       ?? 'home';
$PAGE_TITLE = $PAGE_TITLE ?? (tf(['en' => SITE_NAME_EN, 'ar' => SITE_NAME_AR]) . ' — ' . t('site_tagline'));
$PAGE_DESC  = $PAGE_DESC  ?? t('footer_about');

/* Primary navigation. Items carrying a 'panel' key open the drop-down sheet
   below the bar (markup further down, behaviour in assets/js/main.js). */
$nav = [
    ['key' => 'home',     'label' => t('nav_home'),     'href' => 'index.php',                'panel' => null,       'active' => $PAGE === 'home'],
    ['key' => 'about',    'label' => t('nav_about'),    'href' => 'about.php',                'panel' => 'about',    'active' => $PAGE === 'about'],
    ['key' => 'products', 'label' => t('nav_products'), 'href' => 'products.php',             'panel' => 'products', 'active' => $PAGE === 'products'],
    ['key' => 'certs',    'label' => t('nav_certs'),    'href' => 'index.php#certifications', 'panel' => null,       'active' => false],
    ['key' => 'contact',  'label' => t('nav_contact'),  'href' => 'contact.php',              'panel' => null,       'active' => $PAGE === 'contact'],
];

/* Contents of the "About" panel */
$ABOUT_LINKS = [
    ['href' => 'about.php',                'icon' => 'factory', 'title' => t('menu_about_story'),    'desc' => t('menu_about_story_d')],
    ['href' => 'about.php#facility',       'icon' => 'wire',    'title' => t('menu_about_facility'), 'desc' => t('menu_about_facility_d')],
    ['href' => 'index.php#factory-video',  'icon' => 'bolt',    'title' => t('menu_about_video'),    'desc' => t('menu_about_video_d')],
    ['href' => 'about.php#vision',         'icon' => 'leaf',    'title' => t('menu_about_vision'),   'desc' => t('menu_about_vision_d')],
    ['href' => 'about.php#why',            'icon' => 'shield',  'title' => t('menu_about_why'),      'desc' => t('menu_about_why_d')],
    ['href' => 'about.php#certifications', 'icon' => 'badge',   'title' => t('menu_about_certs'),    'desc' => t('menu_about_certs_d')],
];
?>
<!DOCTYPE html>
<html lang="<?= e($LANG) ?>" dir="<?= e($DIR) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($PAGE_TITLE) ?></title>
    <meta name="description" content="<?= e($PAGE_DESC) ?>">
    <meta name="theme-color" content="#0a2342">
    <link rel="icon" type="image/png" href="assets/images/favicon.png">

    <link rel="canonical" href="<?= e(canonical_url()) ?>">
    <link rel="alternate" hreflang="en" href="<?= e(hreflang_url('en')) ?>">
    <link rel="alternate" hreflang="ar" href="<?= e(hreflang_url('ar')) ?>">
    <link rel="alternate" hreflang="x-default" href="<?= e(canonical_url()) ?>">

    <!-- Social preview. Without these, sharing a link on WhatsApp or LinkedIn
         renders a blank card. The share images are per-language 1200×630. -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e(tf(['en' => SITE_NAME_EN, 'ar' => SITE_NAME_AR])) ?>">
    <meta property="og:locale" content="<?= $IS_RTL ? 'ar_SA' : 'en_US' ?>">
    <meta property="og:locale:alternate" content="<?= $IS_RTL ? 'en_US' : 'ar_SA' ?>">
    <meta property="og:title" content="<?= e($PAGE_TITLE) ?>">
    <meta property="og:description" content="<?= e($PAGE_DESC) ?>">
    <meta property="og:url" content="<?= e(canonical_url()) ?>">
    <meta property="og:image" content="<?= e(abs_url($IS_RTL ? 'assets/images/share-ar.jpg' : 'assets/images/share.jpg')) ?>">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="<?= e(tf(['en' => SITE_NAME_EN, 'ar' => SITE_NAME_AR])) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($PAGE_TITLE) ?>">
    <meta name="twitter:description" content="<?= e($PAGE_DESC) ?>">
    <meta name="twitter:image" content="<?= e(abs_url($IS_RTL ? 'assets/images/share-ar.jpg' : 'assets/images/share.jpg')) ?>">

    <?php /* fonts are self-hosted; preload only what this language paints first */ ?>
    <link rel="preload" as="font" type="font/woff2" href="assets/fonts/inter-latin-400-800.woff2" crossorigin>
    <?php if ($IS_RTL): ?>
      <link rel="preload" as="font" type="font/woff2" href="assets/fonts/plex-arabic-arabic-400.woff2" crossorigin>
      <link rel="preload" as="font" type="font/woff2" href="assets/fonts/plex-arabic-arabic-700.woff2" crossorigin>
    <?php endif; ?>
    <link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
</head>
<body class="lang-<?= e($LANG) ?><?= !empty($BODY_CLASS) ? ' ' . e($BODY_CLASS) : '' ?>" data-dir="<?= e($DIR) ?>">

<!-- ===== Top bar (scrolls away, leaving only the glass nav) ===== -->
<div class="topbar">
    <div class="container topbar__inner">
        <div class="topbar__contact">
            <a href="tel:+<?= e(CONTACT_PHONE_INTL) ?>" class="topbar__item" dir="ltr">
                <?= icon('phone', 'ic') ?><span><?= e(CONTACT_PHONE) ?></span>
            </a>
            <a href="mailto:<?= e(CONTACT_EMAIL) ?>" class="topbar__item">
                <?= icon('mail', 'ic') ?><span><?= e(CONTACT_EMAIL) ?></span>
            </a>
        </div>
        <div class="topbar__right">
            <a class="lang-toggle" href="<?= e(lang_switch_url($LANG === 'ar' ? 'en' : 'ar')) ?>">
                <?= icon('globe', 'ic') ?><span><?= e(t('lang_label')) ?></span>
            </a>
        </div>
    </div>
</div>

<!-- ===== Header / Nav ===== -->
<header class="header" id="header">
    <div class="header__bar">
        <div class="container header__grid">
            <a class="brand" href="index.php" aria-label="<?= e(tf(['en' => SITE_NAME_EN, 'ar' => SITE_NAME_AR])) ?>">
                <img class="brand__logo" src="assets/images/logo.jpg" alt="<?= e(tf(['en' => SITE_NAME_EN, 'ar' => SITE_NAME_AR])) ?>">
            </a>

            <nav class="nav" id="nav" aria-label="Main navigation">
                <ul class="nav__list">
                    <?php foreach ($nav as $item): ?>
                        <li class="nav__item<?= $item['active'] ? ' is-active' : '' ?>">
                            <?php if ($item['panel']): ?>
                                <button type="button" class="nav__link nav__trigger" id="trigger-<?= e($item['panel']) ?>"
                                        data-panel="<?= e($item['panel']) ?>"
                                        aria-expanded="false" aria-controls="panel-<?= e($item['panel']) ?>">
                                    <?= e($item['label']) ?><?= icon('chevron', 'nav__chev') ?>
                                </button>
                            <?php else: ?>
                                <a class="nav__link" href="<?= e($item['href']) ?>"><?= e($item['label']) ?></a>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <div class="header__actions">
                <a class="btn btn--primary btn--sm header__cta" href="contact.php"><?= e(t('get_a_quote')) ?></a>
                <button class="navburger" id="navToggle" aria-expanded="false" aria-controls="navSheet"
                        aria-label="<?= e(t('menu_open')) ?>"><span></span><span></span></button>
            </div>
        </div>
    </div>

    <!-- ===== Desktop drop-down sheet ===== -->
    <div class="drop" id="drop">
        <div class="drop__viewport" id="dropViewport">

            <!-- About -->
            <div class="drop__pane" id="panel-about" data-pane="about" role="region" aria-labelledby="trigger-about">
                <div class="container drop__inner drop__inner--about">
                    <div class="drop__main">
                        <p class="drop__eyebrow"><?= e(t('nav_about')) ?></p>
                        <div class="drop__grid drop__grid--about">
                            <?php $i = 0; foreach ($ABOUT_LINKS as $l): $i++; ?>
                                <a class="mlink" href="<?= e($l['href']) ?>" style="--i:<?= $i ?>">
                                    <span class="mlink__ic"><?= icon($l['icon']) ?></span>
                                    <span class="mlink__txt">
                                        <b><?= e($l['title']) ?></b>
                                        <small><?= e($l['desc']) ?></small>
                                    </span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="drop__side" style="--i:7">
                        <p class="drop__eyebrow"><?= e(t('menu_quick')) ?></p>
                        <ul class="drop__links">
                            <li><a href="products.php"><?= e(t('products_view_all')) ?><?= icon('arrow', 'drop__arrow') ?></a></li>
                            <li><a href="index.php#certifications"><?= e(t('nav_certs')) ?><?= icon('arrow', 'drop__arrow') ?></a></li>
                            <li><a href="contact.php"><?= e(t('get_a_quote')) ?><?= icon('arrow', 'drop__arrow') ?></a></li>
                        </ul>
                        <p class="drop__note"><?= e(t('menu_contact_note')) ?></p>
                        <a class="drop__contact" href="tel:+<?= e(CONTACT_PHONE_INTL) ?>" dir="ltr"><?= icon('phone', 'ic') ?><?= e(CONTACT_PHONE) ?></a>
                    </div>
                </div>
            </div>

            <!-- Products -->
            <div class="drop__pane" id="panel-products" data-pane="products" role="region" aria-labelledby="trigger-products">
                <div class="container drop__inner">
                    <div class="drop__main">
                        <p class="drop__eyebrow"><?= e(t('nav_products')) ?></p>
                        <div class="drop__grid drop__grid--products">
                            <?php /* $np, not $p — product.php keeps its own $p alive across this include */ ?>
                            <?php $i = 0; foreach ($PRODUCTS as $np): $i++; ?>
                                <a class="pmini" href="product.php?id=<?= e($np['id']) ?>" style="--i:<?= $i ?>">
                                    <span class="pmini__thumb"><img src="<?= e($np['image']) ?>" alt="" aria-hidden="true" loading="lazy"></span>
                                    <span class="pmini__txt">
                                        <b><?= e(tf($np['name'])) ?></b>
                                        <small dir="auto"><?= e(tf($np['tagline'])) ?></small>
                                    </span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="drop__side" style="--i:6">
                        <p class="drop__eyebrow"><?= e(t('menu_quick')) ?></p>
                        <ul class="drop__links">
                            <li><a href="products.php"><?= e(t('products_view_all')) ?><?= icon('arrow', 'drop__arrow') ?></a></li>
                            <li><a href="index.php#certifications"><?= e(t('certs_label')) ?><?= icon('arrow', 'drop__arrow') ?></a></li>
                            <li><a href="contact.php"><?= e(t('get_a_quote')) ?><?= icon('arrow', 'drop__arrow') ?></a></li>
                        </ul>
                        <p class="drop__note"><?= e(t('menu_products_note')) ?></p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</header>

<!-- ===== Mobile sheet ===== -->
<div class="navsheet" id="navSheet" aria-hidden="true">
    <div class="navsheet__scroll">
        <div class="container">
            <ul class="navsheet__list">
                <?php $i = 0; foreach ($nav as $item): $i++; ?>
                    <li style="--i:<?= $i ?>">
                        <a class="navsheet__link<?= $item['active'] ? ' is-active' : '' ?>" href="<?= e($item['href']) ?>">
                            <?= e($item['label']) ?><?= icon('chevron', 'navsheet__chev') ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="navsheet__group" style="--i:6">
                <p class="navsheet__label"><?= e(t('nav_products')) ?></p>
                <div class="navsheet__products">
                    <?php foreach ($PRODUCTS as $np): ?>
                        <a class="pmini" href="product.php?id=<?= e($np['id']) ?>">
                            <span class="pmini__thumb"><img src="<?= e($np['image']) ?>" alt="" aria-hidden="true" loading="lazy"></span>
                            <span class="pmini__txt">
                                <b><?= e(tf($np['name'])) ?></b>
                                <small dir="auto"><?= e(tf($np['tagline'])) ?></small>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="navsheet__group" style="--i:7">
                <p class="navsheet__label"><?= e(t('footer_contact')) ?></p>
                <a class="navsheet__contact" href="tel:+<?= e(CONTACT_PHONE_INTL) ?>" dir="ltr"><?= icon('phone', 'ic') ?><?= e(CONTACT_PHONE) ?></a>
                <a class="navsheet__contact" href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= icon('mail', 'ic') ?><?= e(CONTACT_EMAIL) ?></a>
            </div>

            <div class="navsheet__foot" style="--i:8">
                <a class="btn btn--primary btn--block" href="contact.php"><?= e(t('get_a_quote')) ?><?= icon('arrow', 'btn-ic') ?></a>
                <a class="lang-toggle lang-toggle--sheet" href="<?= e(lang_switch_url($LANG === 'ar' ? 'en' : 'ar')) ?>">
                    <?= icon('globe', 'ic') ?><span><?= e(t('lang_label')) ?></span>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="nav-scrim" id="navScrim"></div>

<main id="main">
