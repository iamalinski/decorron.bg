# Decorron – decorron.bg

Website of **Decorron**, an event decoration studio in Veliko Tarnovo, Bulgaria: a digital business card,
portfolio and price catalogue (no shop – every product leads to an inquiry).

*Български превод – по-долу.*

---

## English

### Stack

| Part | Technology |
| --- | --- |
| Backend | Laravel 13, PHP 8.3+, MySQL 8 |
| Public site | Server-rendered Blade (layouts, components, sections, pages). No SPA. |
| Styling | Tailwind CSS 4 + a small custom design system (`resources/css/app.css`) |
| JavaScript | Small vanilla ES modules (`resources/js`). GSAP ScrollSmoother is loaded only on desktop with a fine pointer. Alpine.js was not needed: every interaction is a few lines of vanilla JS, which keeps the strict CSP free of `unsafe-eval`. |
| Admin | Filament 5 at `/admin` |
| Images | Own `ImageService` (GD): every upload gets responsive **AVIF + WebP** variants (480–1920 px), descriptive slug-based file names and mandatory Bulgarian alt text. Used instead of Spatie Medialibrary to keep galleries as simple, re-orderable `{path, alt}` lists. |
| Sitemap | Spatie Laravel Sitemap (with image entries), cached and rebuilt on every content change |
| Tests | PHPUnit feature tests + Playwright UI/UX suite + Lighthouse script |

### Local setup (Laragon)

```bash
composer install
cp .env.example .env            # then set APP_ENV=local, APP_DEBUG=true, APP_URL=http://decorron.bg.test,
                                # DB_USERNAME=root, DB_PASSWORD=, DECORRON_FORCE_CANONICAL=false, ADMIN_PASSWORD=…
php artisan key:generate
php artisan migrate --seed      # demo content + admin user from ADMIN_EMAIL / ADMIN_PASSWORD (~1 min: image variants)
php artisan storage:link
npm install
npm run build                   # or: npm run dev
```

Open **http://decorron.bg.test** (Laragon creates the virtual host automatically) and **http://decorron.bg.test/admin**.

### Tests

```bash
composer test                   # PHP feature + unit tests (SQLite in memory)
npx playwright install chromium # once
npm run test:ui                 # Playwright UI/UX suite; starts `php artisan serve` on :8010
UI_BASE_URL=http://decorron.bg.test npm run test:ui   # …or run it against Laragon's Apache (faster)
npm run lighthouse              # Lighthouse (mobile) → tests/lighthouse/*.html
```

Note for Laragon/Windows: Apache's thread-safe mod_php reads `.env` in a way that is not thread-safe, so under
parallel requests an occasional request can fail with "No application encryption key". When `UI_BASE_URL` is set,
the suite runs `php artisan config:cache` before and `config:clear` after the run. Production setups (php-fpm and
`config:cache`) are not affected.

The UI suite seeds a few **test records** with very long Bulgarian strings (`StressTestSeeder`, names start with
„Тест:“). Delete them in the admin before going live. Full-page screenshots for visual review are written to
`tests/screenshots/` (375, 768 and 1440 px).

What the UI suite checks, for 11 templates × 11 viewports (320 → 1920 px and landscape): horizontal overflow,
clipped or overlapping text, unexpected scrollbars, covered or overlapping controls, 44 px tap targets, CLS,
image alt/dimensions/sizing, euro price format, the open mobile menu, console errors and failed requests.
It also checks that brand fonts (including every Bulgarian letter) are loaded, axe-core (no serious/critical issues),
SEO basics, keyboard navigation (skip link, visible focus, focus traps, Esc), the sticky header with anchors,
smooth scrolling with the keyboard, the inquiry form with and without JavaScript, and that reduced motion or
disabled JavaScript never hides content.

### Queue and scheduler

Inquiry e-mails are queued (`QUEUE_CONNECTION=database`). Add one cron entry:

```cron
* * * * * cd /path/to/decorron.bg && php artisan schedule:run >> /dev/null 2>&1
```

The scheduler runs `queue:work --stop-when-empty` every minute (enough for a small site, no daemon needed) and
rebuilds the sitemap daily. On a VPS you may instead run a Supervisor-managed `php artisan queue:work`.

Useful commands: `php artisan decorron:sitemap`, `php artisan decorron:images [--force]` (regenerate image
variants), `php artisan decorron:remove-test-inquiries`.

### Deployment (Bulgarian shared hosting or VPS)

No Node.js is needed on the server – the public site is plain Blade. Build the assets locally and upload
`public/build`.

1. Point the domain's document root to `public/` (on cPanel/SuperHosting-type hosting put the project one level
   above `public_html` and symlink or copy `public` → `public_html`).
2. Upload the project (without `node_modules`), then: `composer install --no-dev --optimize-autoloader`.
3. Create `.env` from `.env.example` (production values, SMTP password, `ADMIN_PASSWORD`) and run
   `php artisan key:generate`.
4. `php artisan migrate --force` and, on the very first deploy only, `php artisan db:seed --force`
   (demo content) or just `php artisan db:seed --class=AdminUserSeeder --force`.
5. `php artisan storage:link`
6. Cache for speed: `php artisan config:cache && php artisan route:cache && php artisan view:cache && php artisan filament:optimize`
7. Enable HTTPS (Let's Encrypt). `DECORRON_FORCE_CANONICAL=true` redirects http and www to `https://decorron.bg`.
8. Make sure `mod_deflate` or `mod_brotli` and `mod_headers` are enabled – `public/.htaccess` already contains
   compression and long-lived cache rules for `/build`, `/fonts` and image variants.
9. Add the cron entry above and submit `https://decorron.bg/sitemap.xml` in Google Search Console.

### Placeholders to replace before launch

Logo files (light and dark), phone number, real photos (all `demo/` images and the manager photo), final
products and prices, testimonials, policy texts (legal review), Google Search Console code, GA4 / Meta Pixel IDs,
SMTP password, the `StressTestSeeder` test records.

---

## Български

### Технологии

Laravel 13 (PHP 8.3+), MySQL 8, сървърно рендирани Blade шаблони, Tailwind CSS 4 с малка собствена дизайн
система, малки vanilla JS модули (GSAP ScrollSmoother само на настолни устройства), Filament 5 за
администрацията на `/admin`, собствена услуга за изображения (автоматични AVIF и WebP версии), Spatie Sitemap.

### Локална инсталация (Laragon)

```bash
composer install
cp .env.example .env            # за локално: APP_ENV=local, APP_URL=http://decorron.bg.test, DB_USERNAME=root,
                                # DECORRON_FORCE_CANONICAL=false, ADMIN_PASSWORD=…
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install && npm run build
```

Сайт: **http://decorron.bg.test**, администрация: **http://decorron.bg.test/admin**.

### Тестове

`composer test` (PHP тестове), `npm run test:ui` (Playwright – оформление, достъпност, клавиатура, формуляр,
SEO), `npm run lighthouse` (Lighthouse за мобилни). Тестовете добавят записи с дълги текстове, чиито имена
започват с „Тест:“ – изтрийте ги преди публикуване. Екранни снимки: `tests/screenshots/`.

### Опашка и планировчик

Имейлите от запитванията се изпращат през опашка. Добавете cron задача:

```cron
* * * * * cd /път/до/decorron.bg && php artisan schedule:run >> /dev/null 2>&1
```

### Публикуване (споделен хостинг или VPS)

На сървъра не е нужен Node.js. Качете проекта с готовата папка `public/build`, насочете домейна към `public/`,
изпълнете `composer install --no-dev -o`, създайте `.env`, `php artisan key:generate`, `php artisan migrate --force`,
`php artisan storage:link` и кеширащите команди (`config:cache`, `route:cache`, `view:cache`, `filament:optimize`).
Включете HTTPS, проверете дали `mod_deflate`/`mod_brotli` и `mod_headers` са активни и добавете cron задачата.
Подайте `https://decorron.bg/sitemap.xml` в Google Search Console.

### Какво трябва да се замени преди старт

Лого (светла и тъмна версия), телефон, реални снимки, окончателни продукти и цени, отзиви, текстовете на
политиките (правна проверка), код за Google Search Console, GA4 / Meta Pixel, SMTP парола и тестовите записи
„Тест:“.
