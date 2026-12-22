# AgencyAppCare

Health dashboard for agencies looking after older Laravel and CodeIgniter client apps.
Phase 1: Laravel Rescue + Care for older Laravel and CodeIgniter apps, growing into full agency website care: see every client app's health on one screen, get alerted when
something breaks, and send the client a white-label monthly care report.

## What it does
- **Dashboard** — every monitored app with a 0-100 health score, framework/PHP
  version, uptime, response time, SSL expiry and open issues.
- **Connector endpoint** — a small package inside the client app reports queue
  status, failed jobs, scheduler last run, disk usage and database health using a
  per-app secret token. It only reports; it never changes the client app, and no
  client business data is collected.
- **Public checks** — `php artisan care:check` records uptime, status code,
  response time and SSL expiry for every app, no connector needed.
- **Monthly report** — printable white-label care report per app with health
  score, status table and recommended next steps with hour estimates.
- **Upgrade roadmap data** — issues carry severity and estimated hours, ready to
  become a rescue-audit deliverable.

## Run locally
```bash
composer install
cp .env.example .env && php artisan key:generate
php artisan migrate --seed
php artisan serve
php artisan care:check
php artisan test
```

## Roadmap
- Laravel connector package + CodeIgniter connector
- Composer security advisories and support-date warnings
- Email alerts (site down, SSL expiring, queue stopped, disk full)
- Agency accounts, roles and white-label branding
- AgencyCare: all site types, renewals, tasks, SEO audit module, SaaS billing

Built by Aftab Ahmed - Laravel & Livewire developer for agencies.
