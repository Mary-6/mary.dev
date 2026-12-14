# MaryDev Portfolio

A Laravel portfolio website for **MANYI-JI BIH FRU** using the **MaryDev** personal brand.

## Features

- Responsive public portfolio with light and dark mode
- Editable hero, biography, availability, contact details and social links
- Project portfolio with screenshots, detail pages, live links and source-code links
- Skills, professional experience, education, volunteer work, achievements and services sections
- Downloadable CV PDF with admin replacement support
- Contact form with validation, honeypot spam protection, rate limiting and an admin inbox
- Secure password-protected administration dashboard
- SQLite database by default

## Requirements

- PHP 8.3 or newer
- Composer
- SQLite PHP extension

## Local setup

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Visit `http://127.0.0.1:8000`.

## Admin access

The admin dashboard is available at `/login`.

Before seeding, set these values in `.env`:

```bash
ADMIN_EMAIL=bihmary966@gmail.com
ADMIN_PASSWORD=choose-a-strong-password
```

Use a strong unique password and change it periodically from the admin profile page. No administrator account is seeded unless `ADMIN_PASSWORD` is set.

## Contact-form email

Contact messages are always stored in the admin inbox. To also send email notifications, configure the `MAIL_*` values in `.env` with valid SMTP credentials.

## Tests

```bash
php artisan test
```
