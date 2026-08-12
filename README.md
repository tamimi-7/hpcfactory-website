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
  header.php         Top bar + nav + <head>
  footer.php         Footer
  certifications.php Shared certifications section (used by index + about)
  icons.php          Inline SVG icon helper — icon('name', 'css-class')

assets/
  css/style.css              Everything. Brand tokens at the top under :root
  js/main.js                 Nav, scroll-reveal, counters, intro zoom, form
  images/logo.jpg            The real company logo, used as-is
  images/favicon.png         Cropped from the logo artwork
  images/products/*.svg      Five branded product illustrations
  images/facility/*.jpg      Eight real factory photos
  certificates/*.jpg + .pdf  The three ISO certificates
  media/factory.mp4          Factory tour video (~10 MB)

data/messages.log            Contact submissions — gitignored, NOT public
```

### Editing content

Almost all content lives in **two files**:

- `includes/config.php` — contact details, products, certificates, standards, stats, features
- `includes/lang.php` — every interface string, EN and AR

Products and certificates are plain PHP arrays. Add an entry and it appears on
the listing, the detail page and the footer automatically.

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

**RTL.** Arabic is a first-class layout, not a translation layer. Use logical
properties (`inset-inline-start`, `margin-inline`, `text-align:start`) and test
both directions — `?lang=ar` and `?lang=en`. The mobile drawer opens from the
same side as its toggle: right in English, left in Arabic.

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
