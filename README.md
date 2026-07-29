# High Pressure Cables Factory — Website

A bilingual (English / Arabic) marketing website for **High Pressure Cables Factory Co.**, built with **PHP, HTML, CSS and JavaScript**. Content is taken from the factory's profile document; the layout and style follow a modern industrial cable-manufacturer design.

## ✨ Features

- **Multi-page PHP site** with shared header/footer includes (DRY architecture)
- **Bilingual EN / AR** with full **RTL** support and a language toggle (preference saved in a cookie)
- **Data-driven products** — a single PHP array powers the listing, cards and detail pages
- **Working contact form** — server-side validation, spam honeypot, saves submissions to `data/messages.log`, and attempts email
- **Fully responsive** — desktop, tablet and mobile, with a slide-in mobile menu
- **Polished UI** — sticky header, scroll-reveal animations, animated cards, inline SVG icons, Google Fonts (Inter / Poppins / Cairo)

## 📁 Structure

```
HPCF/
├── index.php          # Home (hero, about, vision/mission, features, products, certs, CTA)
├── about.php          # About Us
├── products.php       # All products grid
├── product.php        # Single product detail (?id=...)
├── contact.php        # Contact page + form handler
├── includes/
│   ├── config.php     # Site config, language detection, products & data arrays
│   ├── lang.php       # EN / AR translation strings
│   ├── header.php     # Top bar + navigation
│   ├── footer.php     # Footer
│   └── icons.php      # Inline SVG icon helper
└── assets/
    ├── css/style.css  # All styling
    ├── js/main.js     # Nav, scroll reveal, form, back-to-top
    └── images/        # Logo + cable images
```

## ▶️ How to run

**Option A — PHP built-in server (quickest)**

```powershell
C:\xampp\php\php.exe -S localhost:8000 -t "C:\Users\MLK0\Desktop\osama\HPCF"
```
Then open <http://localhost:8000>.

**Option B — XAMPP / Apache**

1. Copy this `HPCF` folder into `C:\xampp\htdocs\`.
2. Start **Apache** from the XAMPP Control Panel.
3. Open <http://localhost/HPCF/>.

> Requires PHP (already installed with your XAMPP at `C:\xampp\php`).

## ⚙️ Customisation

Edit **`includes/config.php`** to change:

- **Contact details** — `CONTACT_PHONE`, `CONTACT_WHATSAPP`, `CONTACT_EMAIL`, `CONTACT_ADDRESS_*`
  *(these are currently placeholders — replace with the factory's real details)*
- **Social links** — `SOCIAL_FACEBOOK`, `SOCIAL_INSTAGRAM`, `SOCIAL_TWITTER`, `SOCIAL_LINKEDIN`
- **Products** — the `$PRODUCTS` array (names, descriptions, specs, images)
- **Certifications / stats / features** — the `$CERTS`, `$STATS`, `$FEATURES` arrays

Edit **`includes/lang.php`** to tweak any English/Arabic interface text.

Brand colours live at the top of **`assets/css/style.css`** (`--navy-900`, `--accent`, …).

## 📨 Contact form

Submissions are appended to `data/messages.log` (created automatically) so nothing is lost even
without a mail server. To receive emails, configure SMTP/`sendmail` in `php.ini`, or replace the
`mail()` call in `contact.php` with a library such as PHPMailer.

## 📝 Notes / placeholders to replace

- Phone, WhatsApp, e-mail and exact address are sample values.
- The establishment year was left blank in the source document — add it in `lang.php` (`about_p1`) if needed.
- The product cross-section images carry another brand's watermark; replace them with the factory's own photos when available (`assets/images/`).
