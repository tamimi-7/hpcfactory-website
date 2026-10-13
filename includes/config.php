<?php
/**
 * config.php
 * Core configuration, language detection and site data for
 * High Pressure Cables Factory Co. website.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

mb_internal_encoding('UTF-8');

/* ----------------------------------------------------------------
 * Company / contact information
 * NOTE: phone numbers and emails below are PLACEHOLDERS — replace
 * them with the factory's real details.
 * ---------------------------------------------------------------- */
define('SITE_NAME_EN', 'High Pressure Cables Factory Co.');
define('SITE_NAME_AR', 'مصنع كابلات الضغط العالي');
define('SITE_SHORT', 'HPC');

/* Canonical origin. Hard-coded rather than read from HTTP_HOST so social
   crawlers and canonical tags can never be pointed elsewhere by a spoofed
   Host header — the site only ever serves from this domain. */
define('SITE_URL', 'https://hpcfactory.com');

define('CONTACT_PHONE',     '+966 55 299 7676');
define('CONTACT_PHONE_INTL', '966552997676');   // digits only, for tel: links
define('CONTACT_EMAIL',     'sa@hpcfactory.com');

/* Printed product catalogue, published from the catalogue project by
   make_web_sizes.py. The download panels hide themselves if the file is absent. */
define('CATALOGUE_PDF',   'assets/catalogue/HPC-Catalogue-2026.pdf');
define('CATALOGUE_PAGES', 44);

/** Catalogue file size in MB for the download label, or null when not published. */
function catalogue_mb() {
    $bytes = @filesize(__DIR__ . '/../' . CATALOGUE_PDF);
    return $bytes ? round($bytes / 1048576, 1) : null;
}

/* ----------------------------------------------------------------
 * Language detection (en | ar) with cookie persistence
 * ---------------------------------------------------------------- */
$SUPPORTED_LANGS = ['en', 'ar'];

if (isset($_GET['lang']) && in_array($_GET['lang'], $SUPPORTED_LANGS, true)) {
    $LANG = $_GET['lang'];
    setcookie('site_lang', $LANG, time() + 60 * 60 * 24 * 365, '/');
} elseif (isset($_COOKIE['site_lang']) && in_array($_COOKIE['site_lang'], $SUPPORTED_LANGS, true)) {
    $LANG = $_COOKIE['site_lang'];
} else {
    $LANG = 'en';
}

$DIR    = ($LANG === 'ar') ? 'rtl' : 'ltr';
$IS_RTL = ($LANG === 'ar');

require_once __DIR__ . '/lang.php';
$T = $TRANSLATIONS[$LANG];

/* ----------------------------------------------------------------
 * Helper functions
 * ---------------------------------------------------------------- */

/** Escape for safe HTML output. */
function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

/** Translate a UI key for the current language. */
function t($key) {
    global $T;
    return $T[$key] ?? $key;
}

/** Pick the current language value from a ['en'=>..,'ar'=>..] field. */
function tf($field) {
    global $LANG;
    if (is_array($field)) {
        return $field[$LANG] ?? $field['en'] ?? '';
    }
    return $field;
}

/** Build a URL keeping it clean (lang is stored in a cookie). */
function url($path = '') {
    return $path === '' ? 'index.php' : $path;
}

/**
 * Cache-busted asset URL.
 * Static assets are sent with a long max-age, so a returning visitor would
 * otherwise keep an old stylesheet for days after a deploy. Appending the
 * file's modification time changes the URL whenever the file changes, which
 * forces a fresh download while still allowing aggressive caching.
 */
function asset($path) {
    $mtime = @filemtime(__DIR__ . '/../' . $path);
    return $mtime ? $path . '?v=' . $mtime : $path;
}

/**
 * Responsive <picture> for a photo that has generated variants alongside it,
 * named "<name>-<width>w.webp" and "<name>-<width>w.jpg".
 *
 * Emits a WebP <source> plus a JPEG <img> fallback, and degrades to a plain
 * <img> on the original if no variants are present — so adding a new photo
 * without generating variants still renders, just uncompressed.
 *
 * The "w" in the suffix matters: a bare "-320" would collide with real names
 * that end in digits, such as iso-9001.jpg.
 *
 * @param string $src Path to the ORIGINAL, relative to the site root.
 * @param string $alt Empty string for decorative images.
 * @param array  $o   widths, sizes, class, loading, orig_width, fetchpriority, decoding
 */
function photo($src, $alt, array $o = []) {
    $widths = $o['widths'] ?? [480, 960, 1440];
    $sizes  = $o['sizes']  ?? '100vw';
    $base   = preg_replace('/\.(jpe?g|png)$/i', '', $src);
    $ext    = pathinfo($src, PATHINFO_EXTENSION);
    $root   = __DIR__ . '/../';

    $webp = $fallback = [];
    foreach ($widths as $w) {
        $wp = $base . '-' . $w . 'w.webp';
        $jp = $base . '-' . $w . 'w.' . $ext;
        if (is_file($root . $wp)) { $webp[]     = $wp . ' ' . $w . 'w'; }
        if (is_file($root . $jp)) { $fallback[] = $jp . ' ' . $w . 'w'; }
    }
    if (!empty($o['orig_width'])) {
        $fallback[] = $src . ' ' . (int)$o['orig_width'] . 'w';
    }

    $attr = ' src="' . e($src) . '" alt="' . e($alt) . '"'
          . ' loading="' . e($o['loading'] ?? 'lazy') . '"'
          . (isset($o['class'])         ? ' class="' . e($o['class']) . '"' : '')
          . (isset($o['fetchpriority']) ? ' fetchpriority="' . e($o['fetchpriority']) . '"' : '')
          . (isset($o['decoding'])      ? ' decoding="' . e($o['decoding']) . '"' : '')
          . ($alt === '' ? ' aria-hidden="true"' : '');
    if ($fallback) {
        $attr .= ' srcset="' . e(implode(', ', $fallback)) . '" sizes="' . e($sizes) . '"';
    }

    if (!$webp) {
        return '<img' . $attr . '>';
    }
    return '<picture><source type="image/webp" srcset="' . e(implode(', ', $webp))
         . '" sizes="' . e($sizes) . '"><img' . $attr . '></picture>';
}

/** Toggle-language link for the current page. */
function lang_switch_url($to) {
    $path = strtok($_SERVER['REQUEST_URI'], '?');
    return $path . '?lang=' . $to;
}

/** Absolute URL on the canonical domain — og: and canonical cannot be relative. */
function abs_url($path = '') {
    return rtrim(SITE_URL, '/') . '/' . ltrim($path, '/');
}

/**
 * Canonical URL of the current request. Drops ?lang (the language lives in a
 * cookie, so both languages share one URL) but keeps ?id, which selects a
 * genuinely different page.
 */
function canonical_url() {
    $path = ltrim(strtok($_SERVER['REQUEST_URI'] ?? '/', '?'), '/');
    // "/" and "/index.php" are the same page — collapse to the bare domain so
    // the home page does not advertise two canonical URLs
    if ($path === 'index.php') { $path = ''; }
    $url  = abs_url($path);
    if (!empty($_GET['id']) && is_string($_GET['id'])) {   // ?id[]=x must not fatal every page
        $url .= '?id=' . rawurlencode(preg_replace('/[^a-z0-9\-]/', '', $_GET['id']));
    }
    return $url;
}

/** Canonical URL pinned to one language, for hreflang alternates. */
function hreflang_url($lang) {
    $url = canonical_url();
    return $url . (strpos($url, '?') === false ? '?' : '&') . 'lang=' . $lang;
}

/* ----------------------------------------------------------------
 * Site data
 * ---------------------------------------------------------------- */

/* Headline statistics (counters) */
$STATS = [
    ['value' => '100%', 'label' => ['en' => 'Saudi, IEC & British Standards', 'ar' => 'مطابقة للمواصفات السعودية والعالمية والبريطانية']],
    ['value' => '5',    'label' => ['en' => 'Cable & Wire Product Families', 'ar' => 'مجموعات منتجات من الكابلات والأسلاك']],
    ['value' => 'ISO',  'label' => ['en' => 'Internationally Certified',     'ar' => 'معتمد دولياً']],
    ['value' => '24/7', 'label' => ['en' => 'Customer & Technical Support',  'ar' => 'دعم فني وخدمة عملاء']],
];

/* "Why choose us" value pillars (icons are SVG sprite ids) */
$FEATURES = [
    [
        'icon'  => 'shield',
        'title' => ['en' => 'Quality & Safety First', 'ar' => 'الجودة والسلامة أولاً'],
        'text'  => ['en' => 'Reliable, safe cables and wires built for the transmission and distribution of electrical energy.', 'ar' => 'كابلات وأسلاك موثوقة وآمنة مصممة لنقل وتوزيع الطاقة الكهربائية.'],
    ],
    [
        'icon'  => 'bolt',
        'title' => ['en' => 'Latest Technology', 'ar' => 'أحدث التقنيات'],
        'text'  => ['en' => 'Manufactured using the latest equipment, machinery, testing and measurement technologies.', 'ar' => 'تُصنَّع باستخدام أحدث المعدات والآلات وتقنيات الاختبار والقياس.'],
    ],
    [
        'icon'  => 'badge',
        'title' => ['en' => 'Certified & Accredited', 'ar' => 'شهادات واعتمادات'],
        'text'  => ['en' => 'Holding numerous local and international certifications such as ISO and SASO.', 'ar' => 'حاصل على العديد من الشهادات المحلية والدولية مثل الأيزو والساسو.'],
    ],
    [
        'icon'  => 'leaf',
        'title' => ['en' => 'Supporting Vision 2030', 'ar' => 'داعم لرؤية 2030'],
        'text'  => ['en' => 'Durable products that support the development of Saudi Arabia\'s infrastructure and economy.', 'ar' => 'منتجات متينة تدعم تطوير البنية التحتية والاقتصاد في المملكة العربية السعودية.'],
    ],
];

/* ----------------------------------------------------------------
 * Management-system certifications actually held by the factory.
 * Figures below are transcribed from the issued certificates.
 * ---------------------------------------------------------------- */
define('CERT_ISSUER',      'QFS Management Systems LLP');
define('CERT_ACCREDITOR',  'Standards Council of Canada');

$CERTIFICATES = [
    [
        'code'   => 'ISO 9001:2015',
        'file'   => 'iso-9001',
        'number' => 'SCC/INT/2606HR/29697',
        'issued' => '25.06.2026',
        'expiry' => '24.06.2029',
        'name'   => ['en' => 'Quality Management System',            'ar' => 'نظام إدارة الجودة'],
        'text'   => ['en' => 'Confirms our processes consistently deliver products that meet customer and regulatory requirements.',
                     'ar' => 'يؤكد أن عملياتنا تُنتج باستمرار منتجات تلبي متطلبات العملاء والجهات التنظيمية.'],
    ],
    [
        'code'   => 'ISO 14001:2015',
        'file'   => 'iso-14001',
        'number' => 'SCC/INT/2606HR/29698',
        'issued' => '25.06.2026',
        'expiry' => '24.06.2029',
        'name'   => ['en' => 'Environmental Management System',      'ar' => 'نظام الإدارة البيئية'],
        'text'   => ['en' => 'Confirms we manage and reduce the environmental impact of our manufacturing operations.',
                     'ar' => 'يؤكد إدارتنا للأثر البيئي لعمليات التصنيع لدينا والحد منه.'],
    ],
    [
        'code'   => 'ISO 45001:2018',
        'file'   => 'iso-45001',
        'number' => 'SCC/INT/2606HR/29699',
        'issued' => '25.06.2026',
        'expiry' => '24.06.2029',
        'name'   => ['en' => 'Occupational Health & Safety',         'ar' => 'الصحة والسلامة المهنية'],
        'text'   => ['en' => 'Confirms a managed system for protecting the health and safety of everyone on site.',
                     'ar' => 'يؤكد وجود نظام مُدار لحماية صحة وسلامة جميع العاملين في الموقع.'],
    ],
];

/* Product standards our cables are manufactured to (not company certificates) */
$STANDARDS = [
    ['code' => 'SASO',         'name' => ['en' => 'Saudi Standards',         'ar' => 'المواصفات السعودية']],
    ['code' => 'IEC 60228',    'name' => ['en' => 'Conductors',              'ar' => 'الموصلات']],
    ['code' => 'IEC 60227',    'name' => ['en' => 'PVC Cables',              'ar' => 'كابلات PVC']],
    ['code' => 'BS 6004',      'name' => ['en' => 'British Standards',       'ar' => 'المواصفات البريطانية']],
    ['code' => 'BS EN 13602',  'name' => ['en' => 'Copper Conductors',       'ar' => 'موصلات النحاس']],
];

/* ----------------------------------------------------------------
 * Products
 * ---------------------------------------------------------------- */
$PRODUCTS = [
    'multi-core' => [
        'id'    => 'multi-core',
        'image' => 'assets/images/products/multi-core.svg',
        'name'  => ['en' => 'Multi-Core Flexible Cables & Cords', 'ar' => 'الكابلات والأسلاك المرنة متعددة النوى'],
        'tagline' => ['en' => '300/500 V — SASO IEC 60227-5', 'ar' => '300/500 فولت — SASO IEC 60227-5'],
        'short' => [
            'en' => 'Flexible cables for house wiring and appliance flexible cords — 2 to 5 cores of Class 5 flexible copper, for homes, offices and household appliances.',
            'ar' => 'كابلات مرنة لتمديدات المنازل وأسلاك الأجهزة المرنة — من 2 إلى 5 نوى من النحاس المرن فئة 5، للمنازل والمكاتب والأجهزة المنزلية.',
        ],
        'description' => [
            'en' => 'Flexible cables for house wiring and appliance flexible cords, manufactured to Saudi and international standards. The conductors comply with SASO IEC 60228 Class 5 (flexible copper). Each conductor is insulated with PVC/D compound; the cores and fillers are twisted together, and for two-core circular cords the space between cores is filled either by separate fillers or by the sheath filling the interstices. The outer sheath is PVC/ST 5 compound applied around the cores.',
            'ar' => 'كابلات مرنة لتمديدات المنازل وأسلاك الأجهزة المرنة، تُصنَّع وفق المواصفات السعودية والعالمية. تتوافق الموصلات مع SASO IEC 60228 فئة 5 (نحاس مرن). يُعزَل كل موصل بمركب PVC/D، وتُجدَل النوى مع الحشوات معاً، وفي الأسلاك الدائرية ثنائية النواة تُملأ المسافة بين النوى إما بحشوات منفصلة أو بامتداد الغلاف بينها. الغلاف الخارجي من مركب PVC/ST 5 يُطبَّق حول النوى.',
        ],
        'highlights' => [
            ['en' => 'Conductors: 2, 3, 4 or 5 cores — Class 5 flexible copper (SASO IEC 60228).', 'ar' => 'الموصلات: 2 أو 3 أو 4 أو 5 نوى — نحاس مرن فئة 5 (SASO IEC 60228).'],
            ['en' => 'PVC/D insulation around each conductor; cores laid up with fillers.', 'ar' => 'عزل PVC/D حول كل موصل؛ النوى مجدولة مع الحشوات.'],
            ['en' => 'PVC/ST 5 outer sheath (70°C) — white or as per customer request.', 'ar' => 'غلاف خارجي PVC/ST 5 (70°م) — أبيض أو حسب طلب العميل.'],
            ['en' => 'Full colour range: red, yellow, blue, black, grey, brown, green/yellow.', 'ar' => 'مجموعة ألوان كاملة: أحمر، أصفر، أزرق، أسود، رمادي، بني، أخضر/أصفر.'],
        ],
        'specs' => [
            ['label' => ['en' => 'Relevant Standard',    'ar' => 'المواصفة المرجعية'],        'value' => ['en' => 'SASO IEC 60227-5 — CU/PVC/PVC',  'ar' => 'SASO IEC 60227-5 — CU/PVC/PVC']],
            ['label' => ['en' => 'Conductor Material',   'ar' => 'مادة الموصل'],              'value' => ['en' => 'Plain annealed flexible copper, Class 5 (SASO IEC 60228)', 'ar' => 'نحاس مرن مُلدَّن عادي، فئة 5 (SASO IEC 60228)']],
            ['label' => ['en' => 'Insulation',           'ar' => 'العزل'],                    'value' => ['en' => 'Type D PVC',                      'ar' => 'PVC نوع D']],
            ['label' => ['en' => 'Colour Code',          'ar' => 'كود الألوان'],              'value' => ['en' => 'Red, Yellow, Blue, Black, Grey, Brown, Green/Yellow or as per customer request', 'ar' => 'أحمر، أصفر، أزرق، أسود، رمادي، بني، أخضر/أصفر أو حسب طلب العميل']],
            ['label' => ['en' => 'Laying Up',            'ar' => 'الجدل'],                    'value' => ['en' => '2, 3, 4 or 5 cores laid together with fillers', 'ar' => '2 أو 3 أو 4 أو 5 نوى مجدولة معاً مع الحشوات']],
            ['label' => ['en' => 'Outer Jacket',         'ar' => 'الغلاف الخارجي'],           'value' => ['en' => 'PVC/ST 5 (70°C) — White or as per customer request', 'ar' => 'PVC/ST 5 (70°م) — أبيض أو حسب طلب العميل']],
            ['label' => ['en' => 'Temperature Range',    'ar' => 'نطاق درجة الحرارة'],         'value' => ['en' => '70°C; short-circuit 160°C (5 s max)', 'ar' => '70°م؛ دائرة قصر 160°م (5 ثوانٍ كحد أقصى)']],
            ['label' => ['en' => 'Conductor Resistance', 'ar' => 'مقاومة الموصل'],            'value' => ['en' => 'According to SASO IEC 60228',     'ar' => 'وفقاً لـ SASO IEC 60228']],
            ['label' => ['en' => 'Rated Voltage',        'ar' => 'الجهد الاسمي'],             'value' => ['en' => 'U0/U — 300/500 V',                'ar' => 'U0/U — 300/500 فولت']],
            ['label' => ['en' => 'Test Voltage',         'ar' => 'جهد الاختبار'],             'value' => ['en' => 'As per IEC 60227-5 — 2–2.5 kV',   'ar' => 'وفقاً لـ IEC 60227-5 — 2–2.5 ك.ف']],
            ['label' => ['en' => 'Packing',              'ar' => 'التعبئة'],                  'value' => ['en' => 'Coils or wooden drums',           'ar' => 'لفائف أو بكرات خشبية']],
        ],
    ],

    'twin-flat' => [
        'id'    => 'twin-flat',
        'image' => 'assets/images/products/twin-flat.svg',
        'name'  => ['en' => 'Twin & 3-Core Flat Cable', 'ar' => 'الكابل المسطح المزدوج وثلاثي النوى'],
        'tagline' => ['en' => '300/500V — BS 6004', 'ar' => '300/500 فولت — BS 6004'],
        'short' => [
            'en' => 'Flat cable for indoor and domestic applications, suitable for fixed installation in dry and damp locations — over walls, surface clipped or embedded in plaster.',
            'ar' => 'كابل مسطح للتطبيقات الداخلية والمنزلية، مناسب للتركيب الثابت في الأماكن الجافة والرطبة — على الجدران أو مثبت على السطح أو مدفون في الجبس.',
        ],
        'description' => [
            'en' => 'A twin and 3-core flat cable designed for indoor or domestic applications and suitable for fixed installation in dry and damp locations. It can be laid over walls, surface clipped, embedded in plaster or installed over support brackets.',
            'ar' => 'كابل مسطح مزدوج وثلاثي النوى مصمم للتطبيقات الداخلية والمنزلية ومناسب للتركيب الثابت في الأماكن الجافة والرطبة. يمكن تمديده على الجدران أو تثبيته على السطح أو دفنه في الجبس أو تركيبه على حوامل الدعم.',
        ],
        'highlights' => [
            ['en' => 'Conductors: 2 or 3 cores, stranded Class 2 to IEC 60228.', 'ar' => 'الموصلات: 2 أو 3 نوى، مجدولة من الفئة 2 وفق IEC 60228.'],
            ['en' => 'Insulation: PVC Type 1 around the conductor; cores laid parallel.', 'ar' => 'العزل: PVC نوع 1 حول الموصل؛ النوى ممدودة بشكل متوازٍ.'],
            ['en' => 'Outer sheath: polyvinyl chloride compound, PVC Type 6.', 'ar' => 'الغلاف الخارجي: مركب بولي فينيل كلوريد، PVC نوع 6.'],
            ['en' => 'Maximum conductor temperature 70°C; short circuit 160°C (5 s max).', 'ar' => 'أقصى درجة حرارة للموصل 70°م؛ دائرة القصر 160°م (5 ثوانٍ كحد أقصى).'],
        ],
        'specs' => [
            ['label' => ['en' => 'Voltage Rating',        'ar' => 'الجهد الاسمي'],                'value' => ['en' => '300 / 500 V (U0/U)',            'ar' => '300 / 500 فولت (U0/U)']],
            ['label' => ['en' => 'Relevant Standard',     'ar' => 'المواصفة المرجعية'],            'value' => ['en' => 'BS 6004 — CU/PVC/PVC',          'ar' => 'BS 6004 — CU/PVC/PVC']],
            ['label' => ['en' => 'Conductor Material',    'ar' => 'مادة الموصل'],                 'value' => ['en' => 'Plain annealed stranded copper, Class 2 (SASO IEC 60228)', 'ar' => 'نحاس مجدول مُلدَّن عادي، فئة 2 (SASO IEC 60228)']],
            ['label' => ['en' => 'Insulation',            'ar' => 'العزل'],                       'value' => ['en' => 'Type 1 PVC',                     'ar' => 'PVC نوع 1']],
            ['label' => ['en' => 'Colour Code',           'ar' => 'كود الألوان'],                 'value' => ['en' => 'Blue, Brown or as per customer request', 'ar' => 'أزرق، بني أو حسب طلب العميل']],
            ['label' => ['en' => 'Outer Jacket',          'ar' => 'الغلاف الخارجي'],              'value' => ['en' => 'Type 6 PVC — Colour Grey',       'ar' => 'PVC نوع 6 — اللون رمادي']],
            ['label' => ['en' => 'Temperature Range',     'ar' => 'نطاق درجة الحرارة'],            'value' => ['en' => '70°C; short-circuit 160°C (5 s max)', 'ar' => '70°م؛ دائرة قصر 160°م (5 ثوانٍ كحد أقصى)']],
            ['label' => ['en' => 'Conductor Resistance',  'ar' => 'مقاومة الموصل'],               'value' => ['en' => 'According to SASO IEC 60228',    'ar' => 'وفقاً لـ SASO IEC 60228']],
            ['label' => ['en' => 'Test Voltage',          'ar' => 'جهد الاختبار'],                'value' => ['en' => 'As per BS 6004 — 1.5–2.5 kV',    'ar' => 'وفقاً لـ BS 6004 — 1.5–2.5 ك.ف']],
            ['label' => ['en' => 'Volume Resistivity',    'ar' => 'المقاومة النوعية الحجمية'],     'value' => ['en' => '10¹⁰ ohm·cm at 70°C',            'ar' => '10¹⁰ أوم·سم عند 70°م']],
            ['label' => ['en' => 'Packing',               'ar' => 'التعبئة'],                     'value' => ['en' => 'Coils or wooden drums',          'ar' => 'لفائف أو بكرات خشبية']],
        ],
    ],

    'building-wire' => [
        'id'    => 'building-wire',
        'image' => 'assets/images/products/building-wire.svg',
        'name'  => ['en' => 'Building Wires — Stranded & Flexible', 'ar' => 'أسلاك المباني — مجدولة ومرنة'],
        'tagline' => ['en' => '450/750 V — SASO IEC 60227-3', 'ar' => '450/750 فولت — SASO IEC 60227-3'],
        'short' => [
            'en' => 'Single-core non-sheathed cables with stranded (Class 2) or flexible (Class 5) copper conductors for general-purpose building wiring.',
            'ar' => 'أسلاك أحادية النواة غير مغلفة بموصلات نحاسية مجدولة (فئة 2) أو مرنة (فئة 5) للتمديدات العامة في المباني.',
        ],
        'description' => [
            'en' => 'Single-core non-sheathed cable with rigid conductor for general purposes. The conductors comply with the requirements of IEC 60228 — Class 2 for stranded conductors and Class 5 for flexible conductors — and are insulated with PVC compound of Type PVC/C applied around the conductor. Maximum conductor temperature in normal use is 70°C.',
            'ar' => 'سلك أحادي النواة غير مغلف بموصل صلب للأغراض العامة. تتوافق الموصلات مع متطلبات IEC 60228 — فئة 2 للموصلات المجدولة وفئة 5 للموصلات المرنة — وتُعزَل بمركب PVC نوع PVC/C يُطبَّق حول الموصل. أقصى درجة حرارة للموصل في الاستخدام العادي 70°م.',
        ],
        'highlights' => [
            ['en' => 'Class 2 stranded or Class 5 flexible copper conductors (IEC 60228).', 'ar' => 'موصلات نحاسية مجدولة فئة 2 أو مرنة فئة 5 (IEC 60228).'],
            ['en' => 'PVC Type C insulation rated 70°C.', 'ar' => 'عزل PVC نوع C بتصنيف 70°م.'],
            ['en' => 'Colours: red, yellow, blue, black, grey, brown or as per customer request.', 'ar' => 'الألوان: أحمر، أصفر، أزرق، أسود، رمادي، بني أو حسب طلب العميل.'],
            ['en' => 'Short-circuit temperature 160°C (5 s max duration).', 'ar' => 'درجة حرارة دائرة القصر 160°م (5 ثوانٍ كحد أقصى).'],
        ],
        'specs' => [
            ['label' => ['en' => 'Relevant Standard',    'ar' => 'المواصفة المرجعية'],        'value' => ['en' => 'SASO IEC 60227-3 — CU/PVC',       'ar' => 'SASO IEC 60227-3 — CU/PVC']],
            ['label' => ['en' => 'Conductor Material',   'ar' => 'مادة الموصل'],              'value' => ['en' => 'Plain annealed copper — Class 2 stranded / Class 5 flexible (IEC 60228)', 'ar' => 'نحاس مُلدَّن عادي — مجدول فئة 2 / مرن فئة 5 (IEC 60228)']],
            ['label' => ['en' => 'Insulation',           'ar' => 'العزل'],                    'value' => ['en' => 'Type C PVC (70°C)',               'ar' => 'PVC نوع C (70°م)']],
            ['label' => ['en' => 'Colour Code',          'ar' => 'كود الألوان'],              'value' => ['en' => 'Red, Yellow, Blue, Black, Grey, Brown or as per customer request', 'ar' => 'أحمر، أصفر، أزرق، أسود، رمادي، بني أو حسب طلب العميل']],
            ['label' => ['en' => 'Temperature Range',    'ar' => 'نطاق درجة الحرارة'],         'value' => ['en' => '70°C; short-circuit 160°C (5 s max)', 'ar' => '70°م؛ دائرة قصر 160°م (5 ثوانٍ كحد أقصى)']],
            ['label' => ['en' => 'Conductor Resistance', 'ar' => 'مقاومة الموصل'],            'value' => ['en' => 'According to IEC 60228',          'ar' => 'وفقاً لـ IEC 60228']],
            ['label' => ['en' => 'Rated Voltage',        'ar' => 'الجهد الاسمي'],             'value' => ['en' => 'U0/U — 450/750 V',                'ar' => 'U0/U — 450/750 فولت']],
            ['label' => ['en' => 'Test Voltage',         'ar' => 'جهد الاختبار'],             'value' => ['en' => 'As per IEC 60227-1 — 2–2.5 kV',   'ar' => 'وفقاً لـ IEC 60227-1 — 2–2.5 ك.ف']],
            ['label' => ['en' => 'Packing',              'ar' => 'التعبئة'],                  'value' => ['en' => 'Wooden drums or coils',           'ar' => 'بكرات خشبية أو لفائف']],
        ],
    ],

    'thhn-thwn' => [
        'id'    => 'thhn-thwn',
        'image' => 'assets/images/products/thhn-thwn.svg',
        'name'  => ['en' => 'THHN / THWN Nylon-Jacketed Wires', 'ar' => 'أسلاك THHN / THWN بغلاف النايلون'],
        'tagline' => ['en' => '600 V — up to 105°C', 'ar' => '600 فولت — حتى 105°م'],
        'short' => [
            'en' => 'TFFN, THHN & THWN wires with special heat-resistant PVC insulation and a tough nylon jacket, for high heat and water resistance up to 105°C.',
            'ar' => 'أسلاك TFFN وTHHN وTHWN بعزل PVC خاص مقاوم للحرارة وغلاف نايلون متين، لمقاومة عالية للحرارة والماء حتى 105°م.',
        ],
        'description' => [
            'en' => 'TFFN, THHN and THWN wires are designed for special-purpose applications requiring high heat and water resistance, with a maximum operating temperature of 105°C. The stranded conductor complies with SASO GSO IEC TR 62602. The insulation is a special heat-resistant PVC compound rated 105°C, and a nylon jacket is extruded tightly over the insulation for extra mechanical protection.',
            'ar' => 'صُممت أسلاك TFFN وTHHN وTHWN للتطبيقات الخاصة التي تتطلب مقاومة عالية للحرارة والماء، بدرجة حرارة تشغيل قصوى 105°م. يتوافق الموصل المجدول مع SASO GSO IEC TR 62602. العزل من مركب PVC خاص مقاوم للحرارة بتصنيف 105°م، ويُبثَق غلاف نايلون بإحكام فوق العزل لحماية ميكانيكية إضافية.',
        ],
        'highlights' => [
            ['en' => 'Special heat-resistant PVC insulation rated 105°C.', 'ar' => 'عزل PVC خاص مقاوم للحرارة حتى 105°م.'],
            ['en' => 'Tough nylon jacket extruded tightly over the insulation.', 'ar' => 'غلاف نايلون متين مبثوق بإحكام فوق العزل.'],
            ['en' => 'Stranded copper conductor to SASO GSO IEC TR 62602.', 'ar' => 'موصل نحاسي مجدول وفق SASO GSO IEC TR 62602.'],
            ['en' => 'Ideal for high-heat, damp and special-purpose locations.', 'ar' => 'مثالية للأماكن عالية الحرارة والرطبة والتطبيقات الخاصة.'],
        ],
        'specs' => [
            ['label' => ['en' => 'Relevant Standard',    'ar' => 'المواصفة المرجعية'],        'value' => ['en' => 'SASO IEC 60227-3 — CU/PVC/NYLON', 'ar' => 'SASO IEC 60227-3 — CU/PVC/NYLON']],
            ['label' => ['en' => 'Conductor Material',   'ar' => 'مادة الموصل'],              'value' => ['en' => 'Plain annealed copper, Class 2 (SASO GSO IEC TR 62602)', 'ar' => 'نحاس مُلدَّن عادي، فئة 2 (SASO GSO IEC TR 62602)']],
            ['label' => ['en' => 'Insulation',           'ar' => 'العزل'],                    'value' => ['en' => 'PVC 105°C + nylon jacket',        'ar' => 'PVC بتصنيف 105°م + غلاف نايلون']],
            ['label' => ['en' => 'Colour Code',          'ar' => 'كود الألوان'],              'value' => ['en' => 'Red, Yellow, Blue, Black, Grey, Brown or as per customer request', 'ar' => 'أحمر، أصفر، أزرق، أسود، رمادي، بني أو حسب طلب العميل']],
            ['label' => ['en' => 'Temperature Range',    'ar' => 'نطاق درجة الحرارة'],         'value' => ['en' => 'Up to 105°C',                     'ar' => 'حتى 105°م']],
            ['label' => ['en' => 'Conductor Resistance', 'ar' => 'مقاومة الموصل'],            'value' => ['en' => 'According to GSO IEC TR 62602',   'ar' => 'وفقاً لـ GSO IEC TR 62602']],
            ['label' => ['en' => 'Rated Voltage',        'ar' => 'الجهد الاسمي'],             'value' => ['en' => '600 V',                           'ar' => '600 فولت']],
            ['label' => ['en' => 'Test Voltage',         'ar' => 'جهد الاختبار'],             'value' => ['en' => 'As per IEC 60227-3 — 2 kV',       'ar' => 'وفقاً لـ IEC 60227-3 — 2 ك.ف']],
            ['label' => ['en' => 'Packing',              'ar' => 'التعبئة'],                  'value' => ['en' => 'Wooden drums or spools',          'ar' => 'بكرات خشبية أو بكرات صغيرة']],
        ],
    ],

    'bare-copper' => [
        'id'    => 'bare-copper',
        'image' => 'assets/images/products/bare-copper.svg',
        'name'  => ['en' => 'Bare Copper Conductors', 'ar' => 'موصلات نحاسية مكشوفة'],
        'tagline' => ['en' => 'Earthing & energy transmission', 'ar' => 'التأريض ونقل الطاقة'],
        'short' => [
            'en' => 'Uninsulated stranded copper conductors for energy transmission and earthing, with natural resistance to wet, humid and saline climates.',
            'ar' => 'موصلات نحاسية مجدولة غير معزولة لنقل الطاقة والتأريض، بمقاومة طبيعية للأجواء الرطبة والمالحة.',
        ],
        'description' => [
            'en' => 'Our bare copper conductors are principally used in energy transmission installations to maximise thermal and electrical conductivity and to transmit energy with optimal efficiency. This uninsulated wire can also be used as an earthing cable. Copper offers natural resistance against environmental stresses such as wet, humid and saline climates. The conductor is stranded (Class 2 and Class 5) and complies with the requirements of IEC 60228.',
            'ar' => 'تُستخدَم موصلاتنا النحاسية المكشوفة بشكل أساسي في منشآت نقل الطاقة لتحقيق أقصى موصلية حرارية وكهربائية ونقل الطاقة بكفاءة مثالية. يمكن استخدام هذا السلك غير المعزول أيضاً كموصل تأريض. ويتميز النحاس بمقاومة طبيعية للعوامل البيئية مثل الأجواء الرطبة والمالحة. الموصل مجدول (فئة 2 وفئة 5) ويتوافق مع متطلبات IEC 60228.',
        ],
        'highlights' => [
            ['en' => 'Maximum thermal and electrical conductivity.', 'ar' => 'موصلية حرارية وكهربائية قصوى.'],
            ['en' => 'Suitable as an earthing (grounding) conductor.', 'ar' => 'مناسب كموصل تأريض.'],
            ['en' => 'Stranded Class 2 & Class 5 constructions (IEC 60228).', 'ar' => 'تراكيب مجدولة فئة 2 وفئة 5 (IEC 60228).'],
            ['en' => 'Natural resistance to wet, humid and saline environments.', 'ar' => 'مقاومة طبيعية للبيئات الرطبة والمالحة.'],
        ],
        'specs' => [
            ['label' => ['en' => 'Relevant Standard',    'ar' => 'المواصفة المرجعية'],        'value' => ['en' => 'BS EN 13602 & BS EN 60228',       'ar' => 'BS EN 13602 و BS EN 60228']],
            ['label' => ['en' => 'Conductor Material',   'ar' => 'مادة الموصل'],              'value' => ['en' => 'Plain annealed stranded copper, Class 2 (SASO IEC 60228)', 'ar' => 'نحاس مجدول مُلدَّن عادي، فئة 2 (SASO IEC 60228)']],
            ['label' => ['en' => 'Conductor Classes',    'ar' => 'فئات الموصل'],              'value' => ['en' => 'Class 2 & Class 5 stranded',      'ar' => 'مجدول فئة 2 وفئة 5']],
            ['label' => ['en' => 'Conductor Resistance', 'ar' => 'مقاومة الموصل'],            'value' => ['en' => 'According to SASO IEC 60228',     'ar' => 'وفقاً لـ SASO IEC 60228']],
            ['label' => ['en' => 'Packing',              'ar' => 'التعبئة'],                  'value' => ['en' => 'Wooden drums',                    'ar' => 'بكرات خشبية']],
        ],
    ],
];
