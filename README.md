# High Pressure Cables Factory — Website

Bilingual (English / Arabic) marketing site for **High Pressure Cables Factory Co.**
Plain PHP with shared includes — no framework, no build step, no database.

| | |
|---|---|
| **Live site** | <https://hpcfactory.com> |
| **Repository** | <https://github.com/tamimi-7/hpcfactory-website> (private, branch `master`) |
| **Hosting** | Hostinger — Premium Web Hosting, document root `public_html` |
| **Deploy** | Push to `master` → Hostinger auto-deploys (~4 seconds) |

---

## ملخّص سريع بالعربي

- الموقع شغّال على <https://hpcfactory.com> وكل الملفات محفوظة في مستودع GitHub خاص.
- **أي تعديل**: عدّل الملف → `git add -A` ثم `git commit` ثم `git push` → ينشر تلقائياً خلال ثوانٍ. **ما تحتاج مدير الملفات إطلاقاً.**
- اسم المصنع بالعربي: **مصنع كابلات الضغط العالي** (بهذا الترتيب، وبكلمة «كابلات» مو «كيبلات»).
- الموقع مكتوب فيه **«الرياض»** كمنطقة — وهذا مقصود، مع إن عنوان الشهادات هو المدينة الصناعية بالخرج.
- بعد أي تعديل على التصميم، الرابط يتغيّر تلقائياً فما تحتاج تمسح الكاش.

---

## Deploying a change

```bash
cd C:\Tshydan-web\platform
git add -A
git commit -m "describe the change"
git push
```

That is the whole deploy. Hostinger pulls from GitHub automatically.
Check status in hPanel → **Advanced → GIT**, or verify directly:

```bash
curl -s "https://hpcfactory.com/?nocache=$RANDOM" | grep -o "<title>.*</title>"
```

> Manual uploads through Hostinger's File Manager still work, but they are
> **not** needed and will be overwritten by the next push. Prefer git.

---

## Running locally

There is no PHP on this machine by default. Portable install:

```powershell
# download + extract PHP (non-thread-safe x64)
Invoke-WebRequest "https://windows.php.net/downloads/releases/latest/php-8.3-nts-Win32-vs16-x64-latest.zip" -OutFile php.zip
Expand-Archive php.zip .\php

# mbstring is REQUIRED — config.php calls mb_internal_encoding()
$ini = Get-Content .\php\php.ini-development -Raw
$ini = $ini -replace ';extension_dir = "ext"','extension_dir = "ext"' -replace ';extension=mbstring','extension=mbstring'
Set-Content .\php\php.ini $ini -Encoding ascii

.\php\php.exe -S localhost:8123 -t C:\Tshydan-web\platform
```

Then open <http://localhost:8123>. Lint everything before pushing:

```powershell
Get-ChildItem C:\Tshydan-web\platform -Recurse -Filter *.php |
  ForEach-Object { .\php\php.exe -l $_.FullName } |
  Where-Object { $_ -notmatch 'No syntax errors' }
```

---

## Structure

```
index.php          Home — cinematic intro, hero, stats, about, video, vision,
                   why-us, products, certifications, CTA
about.php          About — story, facility gallery, vision/mission, certifications
products.php       All products grid
product.php        Single product (?id=…); unknown id redirects to products.php
contact.php        Contact page + form handler (POST → validate → log → mail)

includes/
  config.php         Contact constants, language detection, helpers, ALL site data
  lang.php           EN/AR interface strings
  header.php         Top bar + glass nav + drop-down panels + mobile sheet + <head>
  page-hero.php      Shared inner-page hero band (about / products / contact)
  footer.php         Footer
  certifications.php Shared certifications section (used by index + about)
  icons.php          Inline SVG icon helper — icon('name', 'css-class')
  sizes.php          GENERATED — standard size tables for product.php (see below)

assets/
  css/style.css              Everything. @font-face, brand + type tokens at the top
  js/main.js                 Menus, scroll-reveal, counters, intro zoom, form
  fonts/*.woff2              Self-hosted Inter + IBM Plex Sans Arabic (6 files)
  images/logo.jpg            The real company logo, used as-is
  images/favicon.png         Cropped from the logo artwork
  images/share.jpg           1200x630 social preview card (English)
  images/share-ar.jpg        1200x630 social preview card (Arabic)
  images/products/*.svg      Five branded product illustrations
  images/facility/*.jpg      Eight real factory photos
  images/facility/*-<w>w.*   Generated WebP + JPEG variants (see "Images" below)
  certificates/*.jpg + .pdf  The three ISO certificates
  certificates/*-<w>w.*      Generated thumbnail variants
  media/factory.mp4          Factory tour video (~10 MB)

data/messages.log            Contact submissions — gitignored, NOT public
```

### Editing content

Almost all content lives in **two files**:

- `includes/config.php` — contact details, products, certificates, standards, stats, features
- `includes/lang.php` — every interface string, EN and AR

Products and certificates are plain PHP arrays. Add an entry and it appears on
the listing, the detail page, the footer **and the Products drop-down menu**
automatically.

### Standard sizes

The "Standard Sizes" table on each product page comes from
`includes/sizes.php`, which is **generated** — do not edit it by hand. It is
built from the same spreadsheet as the printed catalogue, so the website and
the PDF always show the same numbers:

```bash
cd C:\Users\ARTHUR\catalogue
# edit src/product-data.xlsx, then:
python make_web_sizes.py          # rewrites ..\hpcfactory-website\includes\sizes.php
```

Commit and push the website repo as usual. A product with no entry in
`$SIZE_TABLES` simply shows no sizes section.

The same script publishes the printed catalogue: it copies the book PDF to
`assets/catalogue/HPC-Catalogue-2026.pdf` and renders its cover to
`assets/catalogue/cover.{webp,jpg}`. The download panel (products page), the
link under each size table and the footer link all hide themselves if the PDF
is missing. `CATALOGUE_PDF` / `CATALOGUE_PAGES` live in `config.php`.

### Search engines

- `robots.txt` — static; points crawlers at the sitemap.
- `/sitemap.xml` — rewritten to `sitemap.php` (see `.htaccess`), built from
  `$PRODUCTS`, so new products are listed automatically, each with its
  `?lang=en` / `?lang=ar` alternates.
- `www.hpcfactory.com` 301-redirects to `hpcfactory.com` (`.htaccess`), so
  Google sees one copy of each page.

جدول «المقاسات القياسية» في صفحة كل منتج يتولّد من نفس ملف إكسل الكتالوج
المطبوع — عدّل الإكسل وشغّل `python make_web_sizes.py` ثم ارفع التعديل.

### Navigation

A slim translucent bar with Apple-style drop-down panels: **About** and
**Products** open one shared sheet under the bar that animates its own height,
so moving between the two morphs instead of collapsing and re-opening. Panel
contents live in `header.php` (`$nav`, `$ABOUT_LINKS`, and `$PRODUCTS`), labels
in `lang.php` under `menu_*`.

- Opens on hover (110 ms intent delay), on click, and on keyboard focus.
  Hover-open is gated behind `(hover:hover) and (pointer:fine)` and focus-open
  behind `:focus-visible`, so a tap on a touchscreen laptop does not
  open-then-toggle-shut.
- Closes on Escape (focus returns to the trigger), scrim click, focus leaving
  the header, or hovering a plain nav item.
- Below 900 px the panels are `display:none` and a full-screen sheet takes over
  — direction-agnostic, no left/right drawer logic.

### Inner-page hero

`about.php`, `products.php` and `contact.php` all set four variables and require
`includes/page-hero.php`:

```php
$HERO_EYEBROW = t('about_label');
$HERO_TITLE   = t('about_title');
$HERO_TEXT    = t('who_text');
$HERO_CRUMB   = t('nav_about');
require __DIR__ . '/includes/page-hero.php';
```

The band is a two-column grid: text on one side, a panel of the four `$STATS`
facts on the other. The text alone left the opposite half of the band empty,
which read as an unfinished page — obvious in Arabic, where the text hugs the
right edge. Below 900px the panel stacks under the text.

### Images

Photos go through `photo()` in `config.php`, which emits a `<picture>` with a
WebP `<source>` and a JPEG `<img>` fallback:

```php
<?= photo('assets/images/facility/wire-spools.jpg', 'alt text',
      ['sizes' => '(max-width:900px) 46vw, 380px']) ?>
```

Variants live next to the original as `<name>-<width>w.webp` / `.jpg`
(480/960/1440 for photos, 160/320 for certificate thumbnails). **The `w` in the
suffix is load-bearing** — a bare `-320` would also match real filenames that
end in digits, like `iso-9001.jpg`.

Adding a photo without generating variants is safe: `photo()` checks for each
file and falls back to a plain `<img>` on the original. It just won't be
optimised. There is no encoder on the dev machine — the variants were produced
by the browser's own libwebp through `canvas.toBlob`, driven by a throwaway
Node script. Re-run that, or use any tool that writes the same filenames.

`picture{display:contents}` in the stylesheet keeps the wrapper out of the box
tree, so rules written against the `<img>` still resolve against the real
parent. Remove it and every `width:100%` / `object-fit` photo breaks.

### Social preview

`header.php` emits `og:` and `twitter:` tags plus `canonical` and `hreflang`.
`og:image` is per-language (`share.jpg` / `share-ar.jpg`, both 1200x630).
Absolute URLs come from `SITE_URL` in `config.php`, deliberately hard-coded
rather than read from `HTTP_HOST` so a spoofed Host header cannot repoint them.
After changing a share image, re-scrape it in the Facebook and LinkedIn post
inspectors — both cache aggressively.

### Typography

Inter (Latin) + IBM Plex Sans Arabic, **self-hosted** from `assets/fonts/` via
`@font-face` at the top of `style.css` — no connection to Google. Inter ships as
one variable file per subset (400–800 in a single download); IBM Plex Sans
Arabic has no variable build, so it is one file per weight, arabic subset only,
and Latin inside Arabic pages falls through to Inter. `header.php` preloads only
what the current language paints first. Filenames carry Google's content hash,
so `.htaccess` caches them for a year. Size, weight and tracking go through tokens on `:root`
(`--w-head`, `--track-tight/-body/-label/-wide/-wider`, `--lh-body`) which
`.lang-ar` overrides. **Never hard-code `letter-spacing` or `font-weight:800`** —
use the tokens, or Arabic breaks (see below).

---

## Current facts

**Contact** — phone `+966 55 299 7676`, email `sa@hpcfactory.com`.
These are the only two channels shown; WhatsApp, social links, the postal
address and the map were deliberately removed.

**Products** (5, all with branded SVG illustrations):

| id | Product | Rating / standard |
|---|---|---|
| `multi-core` | Multi-Core Flexible Cables & Cords | 300/500 V — SASO IEC 60227-5 |
| `twin-flat` | Twin & 3-Core Flat Cable | 300/500 V — BS 6004 |
| `building-wire` | Building Wires — Stranded & Flexible | 450/750 V — SASO IEC 60227-3 |
| `thhn-thwn` | THHN / THWN Nylon-Jacketed Wires | 600 V — up to 105 °C |
| `bare-copper` | Bare Copper Conductors | BS EN 13602, Class 2 & 5 |

Specs were transcribed from the factory's technical datasheet.

**Certifications** — three real, currently valid certificates, shown as the
actual documents with a link to each PDF:

| Standard | Certificate No. | Issued | Expires |
|---|---|---|---|
| ISO 9001:2015 — Quality | SCC/INT/2606HR/29697 | 25.06.2026 | 24.06.2029 |
| ISO 14001:2015 — Environmental | SCC/INT/2606HR/29698 | 25.06.2026 | 24.06.2029 |
| ISO 45001:2018 — Health & Safety | SCC/INT/2606HR/29699 | 25.06.2026 | 24.06.2029 |

Issued by QFS Management Systems LLP, accredited by Standards Council of Canada.
Scope: *Manufacturing of copper and electrical cables*.
`SASO / IEC 60228 / IEC 60227 / BS 6004 / BS EN 13602` are **product standards**,
kept visually separate because they are not company certificates.

> **Note:** the certificates give the address as *Al-Kharj Industrial City*.
> The site says "Riyadh" throughout. This is intentional — Riyadh is the region,
> Al-Kharj is the city within it.

---

## Things that will bite you

**Cache.** Static assets are sent with `max-age=604800` (7 days) by `.htaccess`.
CSS and JS URLs are therefore versioned via `asset()` in `config.php`, which
appends the file's mtime. **Any new stylesheet or script must go through
`asset()`** or returning visitors will keep a stale copy for a week. This
already caused one "the site is broken on desktop but fine on mobile" report.

**Icon sizing.** `icon('arrow', 'btn-ic')` only gets a size from `.btn .btn-ic`.
Used outside a `.btn`, an unsized inline SVG takes its natural size and can
stretch a whole grid track — which once blew a certificate thumbnail up to full
page width. A base `.btn-ic` fallback now exists, but prefer `.ic` or give the
icon its own sized class.

**Gradients on zero-area shapes.** An SVG `linearGradient` with the default
`objectBoundingBox` units renders nothing on a perfectly horizontal or vertical
line, because the bounding box has zero height/width. Use a `<rect>`, or set
`gradientUnits="userSpaceOnUse"`.

**Headless screenshots lie about mobile.** Headless Edge enforces a minimum
viewport around 504 px, so `--window-size=390,…` lays out at 504 px and simply
crops the image — which looks exactly like horizontal overflow but is not. To
test a real narrow width, force it: inject
`html,body{width:390px!important}` and check `document.body.scrollWidth`.

**Arabic typography.** `letter-spacing` breaks the joins between Arabic
letters — a tracked Arabic headline renders as disconnected characters. Every
tracking value therefore goes through a `--track-*` token that `.lang-ar` sets
to `0`. Same for weight: IBM Plex Sans Arabic stops at 700, so display headings
use `font-weight:var(--w-head)` (800 Latin / 700 Arabic) rather than a literal.

**RTL.** Arabic is a first-class layout, not a translation layer. Use logical
properties (`inset-inline-start`, `margin-inline`, `text-align:start`) and test
both directions — `?lang=ar` and `?lang=en`.

**Hiding things off-canvas breaks RTL.** The contact form's honeypot used
`position:absolute;left:-9999px`. In LTR that overflows toward the inline start
and is ignored; in **RTL it is scrollable overflow**, and it pushed
`document.documentElement.scrollWidth` from 1265px to ~11000px on
`contact.php?lang=ar`. `body{overflow-x:hidden}` masked it from users, but it
broke screenshot/rendering tools outright. Use `.visually-hidden` (clip-based)
for anything that must exist in the DOM without being seen. Quick check on any
page: `document.documentElement.scrollWidth > document.documentElement.clientWidth`
should be `false` in **both** languages.

**`$p` in includes.** `header.php` and `footer.php` both loop over `$PRODUCTS`.
They use `$np`/`$p` respectively — and `product.php` keeps its own `$p` alive
across the header include, so the header's loop variable must NOT be `$p` or
the detail page renders the wrong product.

**`.gitignore`.** `/data/*.log` is ignored but `data/.htaccess` is tracked on
purpose — that file is what keeps submitted messages private in production.

---

## Security

`data/messages.log` was publicly readable at the start of this project; anyone
could open `hpcfactory.com/data/messages.log` and read every submitted name,
email and phone number. It is now blocked.

- `.htaccess` (root) — no directory listing; denies `.log`, `.md`, `.gitignore`, `.htaccess`
- `data/.htaccess` — denies the whole folder
- `includes/.htaccess` — denies direct access to PHP includes

Verify after any hosting change:

```bash
curl -o /dev/null -s -w "%{http_code}\n" https://hpcfactory.com/data/messages.log   # expect 403
curl -o /dev/null -s -w "%{http_code}\n" https://hpcfactory.com/includes/config.php # expect 403
```

The contact form always appends to `data/messages.log`, then attempts `mail()`
to `sa@hpcfactory.com`. Shared hosting mail is unreliable — **the log is the
source of truth**. If delivery matters, move to SMTP/PHPMailer against the real
mailbox.

---

## Ideas / not done

- Replace the two remaining generic images (`hero-cable.svg`) if better art exists
- Contact form emails are best-effort; consider SMTP
- No sitemap.xml / robots.txt yet
- Product `specs` arrays are empty for `bare-copper`'s highlights beyond the basics
