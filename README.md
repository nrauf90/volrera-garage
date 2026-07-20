# Voltera Garage

Mobile-first PHP website for doorstep oil changes and basic car maintenance. Vanilla PHP MVC, MySQL, Tailwind CSS (CDN), and PHPMailer.

**Brand:** Voltera Garage · [volteragarage.com](https://volteragarage.com)

## Requirements

- PHP 8.1+
- MySQL 5.7+ / MariaDB
- Composer
- Apache with `mod_rewrite` **or** PHP built-in server

## Setup

### 1. Install dependencies

```bash
composer install
```

### 2. Configure

Copy local config and edit database / mail settings:

```bash
copy app\Config\config.local.php.example app\Config\config.local.php
```

Key settings in `app/Config/config.php` (overridden by `config.local.php`):

- `app.url` — e.g. `http://localhost:8000`
- `app.email` — `hello@volteragarage.com`
- `db.*` — MySQL credentials
- `mail.enabled` — set `true` and fill SMTP to send emails
- `mail.from_email` — `noreply@volteragarage.com`
- `mail.admin_email` — `admin@volteragarage.com`

### 3. Database

```bash
mysql -u root -p < database/schema.sql
```

Or import `database/schema.sql` via phpMyAdmin (XAMPP).

Creates database `doorstep_auto_care` with tables, sample services, ZIPs, testimonials, and an admin user.

### 4. Run

**PHP built-in server (recommended for local):**

```bash
php -S localhost:8000 -t public public/router.php
```

Open http://localhost:8000

**Apache / XAMPP:** point the vhost or `htdocs` alias document root to `public/`, or place the project under `htdocs` and use the root `.htaccess` rewrite into `public/`.

## Default admin

- URL: `/admin/login`
- Email: `admin@volteragarage.com`
- Password: `Admin@123`

Change this password after first login (update hash in `admins` table).

## Contact emails

| Use | Address |
|-----|---------|
| Public contact | hello@volteragarage.com |
| Admin notifications | admin@volteragarage.com |
| Transactional from | noreply@volteragarage.com |

## Features

| Area | What’s included |
|------|-----------------|
| Public | Home, Services (modals), Book, About, Contact |
| Booking | Validation, ZIP coverage, slot capacity check, AJAX submit, confirmation page |
| Mail | Customer + admin booking emails; inquiry alert (when SMTP enabled) |
| Admin | Dashboard reports, bookings filter/status, services CRUD, inquiries |

## Project structure

```
app/
  Config/       Application config
  Controllers/  Public + Admin controllers
  Core/         Router, Database, Auth, Validator, Mailer
  Models/       PDO data access
  Views/        PHP templates
database/
  schema.sql    Schema + seed data
public/         Web root (index.php, assets, logo)
design-system/
  MASTER.md     Visual design rules
```

## Security notes

- PDO prepared statements for all queries
- CSRF tokens on POST forms
- `htmlspecialchars` via `e()` on output
- Session regeneration on admin login
- Secrets in `config.local.php` (gitignored)

## Sample service ZIPs

Seeded coverage includes NYC / nearby sample ZIPs such as `10001`, `10002`, `11201`, `07030`. Add rows to `service_zips` for your area.

## License

MIT — adapt freely for your garage business.
