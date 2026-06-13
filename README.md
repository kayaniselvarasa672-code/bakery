## Baker Best — Artisan Bakery Website

Modern, accessible, SEO-ready website + PHP/MySQL backend for the fictional “Baker Best” bakery. Includes multipage frontend, order & contact workflows, admin dashboard, JSON API, and deployment instructions.

---

### 📁 Project Structure
```
bakery/
├── public/
│   ├── index.html        # Home (hero, slider, IG preview)
│   ├── about.html        # Story, values, team
│   ├── menu.html         # Filter/search menu
│   ├── order.html        # Order form (client validation)
│   ├── gallery.html      # Masonry gallery + lightbox
│   ├── contact.html      # Map, contact info, contact form
│   ├── sitemap.xml       # SEO sitemap (update domain)
│   ├── robots.txt        # Basic crawling rules
│   └── assets/
│       ├── css/style.css # Theme variables, layout, components
│       ├── js/main.js    # Interactivity (slider, forms, etc.)
│       └── images/       # Placeholder for local assets
├── backend/
│   ├── config.sample.php # Copy → config.php and edit creds
│   ├── config.php        # Runtime config (git-ignore in prod)
│   ├── db.php            # mysqli connection helper
│   ├── helpers.php       # Validation, JSON responses, etc.
│   ├── mailer.php        # Simple mail transport hook
│   ├── order.php         # POST /order handler
│   ├── contact.php       # POST /contact handler
│   ├── menu.php          # GET /menu JSON endpoint
│   └── admin.php         # Password-protected dashboard
└── database/
    └── schema.sql        # Tables + seed data
```

---

### ✅ Requirements & Tooling
- PHP 8.1+ with `mysqli` and `openssl` extensions
- MySQL 8+ (or MariaDB 10.5+) with UTF8MB4 support
- Web server (Apache/Nginx) pointing `DocumentRoot` to `public/`
- Optional: Composer + PHPMailer if you want richer SMTP handling

---

### 🚀 Setup & Local Run
1. **Clone / copy files**
   ```bash
   git clone <repo-url> baker-best
   cd baker-best
   ```
2. **Database**
   ```bash
   mysql -u root -p < database/schema.sql
   ```
   - Creates `baker_best` DB, `products`, `orders`, `contact_messages`.
3. **Configure backend**
   - Copy `backend/config.sample.php` → `backend/config.php`.
   - Update DB credentials (`db` block), notification recipient (`mail.to`), and set temporary admin credentials (`admin` block).
   - For SMTP: set `transport => 'smtp'` and fill the `smtp_*` keys (host, port, username, password, secure).
4. **Serve**
   - Quick preview: `cd public && php -S localhost:8000`
   - Apache/Nginx: set `DocumentRoot` to `<project>/public` and create an alias or rewrite rule to expose `backend/*.php`. Example Apache snippet:
     ```apache
     Alias /api /path/to/bakery/backend
     <Directory /path/to/bakery/backend>
       Require all granted
     </Directory>
     ```
     Then change form actions to `/api/order.php`, etc., or move backend scripts inside `public/api/`.

---

### 📡 API & Forms
| Endpoint            | Method | Description                            |
|---------------------|--------|----------------------------------------|
| `/backend/order.php`   | POST   | Validates + saves orders, sends email |
| `/backend/contact.php` | POST   | Stores contact message + email alert  |
| `/backend/menu.php`    | GET    | JSON list of products                  |
| `/backend/admin.php`   | GET    | Basic auth dashboard (session login)   |

**Order & Contact forms** already POST to `../backend/...` (relative from `public`). If your server blocks paths outside the docroot, expose `/backend/` via alias or relocate the scripts under `public/api/` and adjust the links.

**Duplicate submission guard**: both forms hash payloads and store in session to prevent rapid double posts.

**Email sending**: `mailer.php` currently uses PHP’s `mail()` by default. Switch to SMTP in config or integrate PHPMailer:
```php
// Example hook inside mailer.php if you add PHPMailer
$mailer = new PHPMailer(true);
$mailer->isSMTP();
...
```

---

### 🛠 Customization
- **Theme colors / fonts**: edit CSS variables at the top of `assets/css/style.css`.
- **Typography**: Google Fonts (`Dancing Script`, `Source Sans 3`) loaded in each HTML head.
- **Hero content, copy, prices**: edit respective HTML files.
- **Product catalog**: update `database/schema.sql` seeds or use the admin DB to insert new rows; `menu.php` will reflect instantly.
- **Images**: replace URLs with local files under `public/assets/images/` and update `src` attributes.
- **Instagram feed**: currently static placeholders; wire up LightWidget, SnapWidget, or official API by replacing `renderInstagramPreview()` in `assets/js/main.js`.

---

### 🛡 Security & Production Hardening
- Move `backend/config.php` outside the web root if possible and `require` via absolute path.
- Enforce HTTPS with HSTS, secure cookies (`session.cookie_secure = On`).
- Rate limit forms (Apache `mod_evasive`, Nginx `limit_req`, or add Google reCAPTCHA/hCaptcha).
- Log errors to a non-public path (`error_log = /var/log/baker-best.log`).
- Replace the simple admin password check with stronger auth (hashed passwords, CSRF tokens, MFA, or integrate with an admin framework).
- Configure CORS headers in `menu.php` only if you expose the API publicly.

---

### ♿ Accessibility Checklist
- Semantic landmarks: skip link, `<header>`, `<nav>`, `<main>`, `<footer>`.
- Proper heading hierarchy and descriptive alt text for all images.
- Keyboard-friendly navigation, focus outlines, and expanded states (`aria-expanded`, `aria-hidden`) for mobile nav.
- Forms use `<label>` associations, required messaging, and `aria-live` feedback.
- Contrast tested (dark text on light backgrounds); enlarge text via browser zoom without breaking layout.
- Lightbox closes via Esc and overlay click.

---

### 🔍 SEO Checklist
- Title + meta description per page.
- Open Graph tags on Home; replicate for other pages as needed.
- JSON-LD LocalBusiness schema in `index.html`.
- `sitemap.xml` + `robots.txt` (update domain before launching).
- Canonical tag on Home.
- Fast-loading assets (no blocking scripts; `defer` used for main JS).

---

### 🧪 Manual Test Plan
1. **Navigation**: traverse all pages on desktop + mobile widths. Confirm sticky header, skip link, and hamburger menu behavior.
2. **Slider**: auto-advance + manual controls; pause on hover.
3. **Menu filters/search**: click each category; search keywords to verify filtering.
4. **Order form**:
   - Required fields, email/phone validation, at least one item.
   - Submit valid order: confirm success page, DB row in `orders`, email notification.
   - Submit duplicate quickly: expect duplicate warning.
5. **Contact form**: similar validation; check `contact_messages` table and email.
6. **Gallery lightbox**: open/close using click + Esc.
7. **Admin dashboard**: log in, verify latest orders/messages, log out.
8. **API health**: visit `/backend/menu.php` to view JSON; optionally fetch from JS for SPA use.
9. **Progressive enhancement**: disable JS—content should remain readable; forms still post server-side (client validation simply won’t run).
10. **Responsive layout**: test ≤480px, tablets, large desktop.

---

### 📸 Placeholder Assets
- All photos use Unsplash hotlinks (credit photographers in production).
- Recommend swapping with your own images stored in `public/assets/images` and compressing via Squoosh/TinyPNG.

---

### 📬 SMTP / API Keys
- Store SMTP credentials as environment vars or outside the repo (`config.php` should `getenv()`).
- For Instagram embeds or Google Maps API (instead of iframe), keep keys in server-side config and never hardcode in the client bundle.

---

### 🔮 Future Enhancements
- Add payment gateway (Stripe Checkout) to `order.php`.
- Build inventory management/admin UI (edit products, mark sold-out items).
- Queue emails via a job worker (Redis + Supervisor) for resilience.
- Add automated tests (PHPUnit for backend, Playwright/Cypress for frontend flows).
- Implement i18n and allow the theme colors to switch via CSS custom properties toggles.

---

Need help deploying on a particular host or containerizing with Docker? Let me know! 🎉

