# Portal Seminar & Bimbingan Farmasi Unpad

Internal web application for Fakultas Farmasi Universitas Padjadjaran to manage department seminars, seminar registration, approval workflows, flyer generation, attendance validation, and S1/S2/S3 guidance logbooks.

## Stack

- Laravel 12
- PostgreSQL
- Inertia + React
- Tailwind CSS
- Redis-ready queue and cache
- PHPUnit tests

## Local Requirements

- PHP 8.2+
- Composer
- Node.js 22+ and npm
- PostgreSQL 14+
- Redis, optional for local development but recommended

## Setup

1. Install dependencies.

   ```bash
   composer install
   npm install
   ```

2. Create the local environment file.

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Create a PostgreSQL database named `farmasi_unpad_portal`, then confirm these values in `.env`.

   ```dotenv
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=farmasi_unpad_portal
   DB_USERNAME=postgres
   DB_PASSWORD=
   ```

4. Run migrations and seed the dummy account.

   ```bash
   php artisan migrate --seed
   ```

5. Start the development servers.

   ```bash
   php artisan serve
   npm run dev
   ```

6. Open `http://localhost:8000`.

## Dummy Logins

The database seeder creates dummy users for each V1 role. All dummy accounts use password `password`.

| Role | Email |
|---|---|
| Super Admin Fakultas | `super.admin.fakultas@farmasi-unpad.test` |
| Admin Departemen | `admin.kimia@farmasi-unpad.test` |
| Kepala Departemen | `kepala.kimia@farmasi-unpad.test` |
| Pembimbing | `pembimbing.kimia@farmasi-unpad.test` |
| Ko-Pembimbing | `kopembimbing.bio@farmasi-unpad.test` |
| Mahasiswa | `mahasiswa.s1@farmasi-unpad.test` |
| Sivitas Viewer | `viewer.civitas@farmasi-unpad.test` |
| Legacy demo viewer | `demo.civitas@unpad.test` |

Use dummy data only. Do not add real student, lecturer, credential, token, or institutional personal data to seeders or fixtures.

## Test Commands

Run backend tests:

```bash
php artisan test
```

Run the frontend production build:

```bash
npm run build
```

The test suite uses in-memory SQLite through `phpunit.xml`, while local development defaults to PostgreSQL in `.env.example`.

## Pilot QA

Before UAT or pilot verification, run:

```bash
php artisan migrate:fresh --seed
php artisan test
npm run build
composer validate
php artisan route:list
```

Pilot materials:

- `docs/uat-scenarios.md` for role-based UAT scenarios.
- `docs/pilot-readiness-checklist.md` for go/no-go readiness checks.
- `docs/sop-quick-guide.md` for short operator guidance.

## Zoom Attendance CSV

EPIC-04B supports manual Zoom participant report uploads as CSV for online and hybrid events. A dummy sample is available at `samples/zoom-report-sample.csv`. Supported headers include `Name`, `User Email` or `Email`, `Join Time`, `Leave Time`, and `Duration (Minutes)`.

## V1 Boundaries

V1 uses local application login, manual imports, manual Zoom report upload, and Google Drive links only. Do not implement PAuS/SSO, SIAT, Zoom API, Google Drive API permission checks, Google Calendar, or WhatsApp notification unless a specific backlog task requires it.
