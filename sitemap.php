<?php
/**
 * sitemap.php — served as /sitemap.xml (see .htaccess).
 *
 * Built from $PRODUCTS, so a new product appears here automatically. Each URL
 * lists its English and Arabic alternates with the same hreflang scheme the
 * pages declare in <head> (header.php): ?lang=en / ?lang=ar, and the bare URL
 * as x-default.
 */
require_once __DIR__ . '/includes/config.php';

$pages = [
    ['path' => '',             'file' => 'index.php',    'priority' => '1.0'],
    ['path' => 'products.php', 'file' => 'products.php', 'priority' => '0.9'],
    ['path' => 'about.php',    'file' => 'about.php',    'priority' => '0.7'],
    ['path' => 'contact.php',  'file' => 'contact.php',  'priority' => '0.6'],
];
foreach ($PRODUCTS as $p) {
    $pages[] = ['path' => 'product.php?id=' . $p['id'], 'file' => 'product.php', 'priority' => '0.8'];
}

/** A page changes when its template or the shared data does. */
function lastmod($file) {
    $times = [@filemtime(__DIR__ . '/' . $file), @filemtime(__DIR__ . '/includes/config.php')];
    if ($file === 'product.php') {
        $times[] = @filemtime(__DIR__ . '/includes/sizes.php');
    }
    return date('Y-m-d', max($times));
}

function lang_url($path, $lang) {
    return abs_url($path) . (strpos($path, '?') === false ? '?' : '&') . 'lang=' . $lang;
}

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
<?php foreach ($pages as $pg): $loc = abs_url($pg['path']); ?>
  <url>
    <loc><?= e($loc) ?></loc>
    <lastmod><?= lastmod($pg['file']) ?></lastmod>
    <priority><?= $pg['priority'] ?></priority>
    <xhtml:link rel="alternate" hreflang="en" href="<?= e(lang_url($pg['path'], 'en')) ?>"/>
    <xhtml:link rel="alternate" hreflang="ar" href="<?= e(lang_url($pg['path'], 'ar')) ?>"/>
    <xhtml:link rel="alternate" hreflang="x-default" href="<?= e($loc) ?>"/>
  </url>
<?php endforeach; ?>
</urlset>
