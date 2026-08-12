<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/icons.php';

$PAGE       = $PAGE       ?? 'home';
$PAGE_TITLE = $PAGE_TITLE ?? (tf(['en' => SITE_NAME_EN, 'ar' => SITE_NAME_AR]) . ' — ' . t('site_tagline'));
$PAGE_DESC  = $PAGE_DESC  ?? t('footer_about');

$nav = [
    ['key' => 'home',     'label' => t('nav_home'),     'href' => 'index.php',          'active' => $PAGE === 'home'],
    ['key' => 'about',    'label' => t('nav_about'),    'href' => 'about.php',          'active' => $PAGE === 'about'],
    ['key' => 'products', 'label' => t('nav_products'), 'href' => 'products.php',       'active' => $PAGE === 'products'],
    ['key' => 'certs',    'label' => t('nav_certs'),    'href' => 'index.php#certifications', 'active' => false],
    ['key' => 'contact',  'label' => t('nav_contact'),  'href' => 'contact.php',        'active' => $PAGE === 'contact'],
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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
</head>
<body class="lang-<?= e($LANG) ?><?= !empty($BODY_CLASS) ? ' ' . e($BODY_CLASS) : '' ?>" data-dir="<?= e($DIR) ?>">

<!-- ===== Top bar ===== -->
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
    <div class="container header__inner">
        <a class="brand" href="index.php" aria-label="<?= e(tf(['en' => SITE_NAME_EN, 'ar' => SITE_NAME_AR])) ?>">
            <img class="brand__logo" src="assets/images/logo.jpg" alt="<?= e(tf(['en' => SITE_NAME_EN, 'ar' => SITE_NAME_AR])) ?>">
        </a>

        <nav class="nav" id="nav" aria-label="Main navigation">
            <button class="nav__close" id="navClose" aria-label="Close menu"><?= icon('close') ?></button>
            <ul class="nav__list">
                <?php foreach ($nav as $item): ?>
                    <li><a class="nav__link<?= $item['active'] ? ' is-active' : '' ?>" href="<?= e($item['href']) ?>"><?= e($item['label']) ?></a></li>
                <?php endforeach; ?>
            </ul>
            <a class="btn btn--primary nav__cta" href="contact.php"><?= e(t('get_a_quote')) ?><?= icon('arrow', 'btn-ic') ?></a>
        </nav>

        <button class="nav__toggle" id="navToggle" aria-label="Open menu" aria-expanded="false">
            <?= icon('menu') ?>
        </button>
    </div>
</header>
<div class="nav-overlay" id="navOverlay"></div>

<main id="main">
