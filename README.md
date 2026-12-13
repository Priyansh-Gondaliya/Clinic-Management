# Clinic Management System

A single-doctor clinic app built on Laravel 12 and Blade: patients, visits, treatments, medicine stock, payments and reports. One clinic account protects every page, the UI is server-rendered with Tailwind CSS, and the database is PostgreSQL (Supabase). Every screen works on phone, tablet and laptop.

---

## Contents

- [What it does](#what-it-does)
- [Tech stack](#tech-stack)
- [Quick start](#quick-start)
- [Configuration](#configuration)
- [Authentication](#authentication)
- [Database schema](#database-schema)
- [Routes](#routes)
- [Business rules](#business-rules)
- [Performance and caching](#performance-and-caching)
- [Responsive design](#responsive-design)
- [Seed data](#seed-data)
- [Testing](#testing)
- [Deployment](#deployment)
- [Project structure](#project-structure)
- [Troubleshooting](#troubleshooting)
- [Known limitations](#known-limitations)
- [Related documents](#related-documents)
- [License](#license)

---

## What it does

### Dashboard (`/`)
- Quick actions: New Visit, New Patient, Pending Payments, Medicines.
- Today's stats: visits, new patients, income, number of unpaid payments.
- Medicine alerts: count low on stock (`stock_quantity < 5`) and count expired.
- Monthly visits chart and top-5 medicine usage chart (Chart.js loaded from jsDelivr CDN).
- Recent visits (last 5) with paid/pending status, and recent payments (last 5).

### Patients (`/patients`)
- List with search by name or contact, payment-status filter, last-visit column, 10 per page.
- Create and edit with validation: name, age (0–150), gender (male/female/other), address, contact, regular-patient flag.
- Show page lists all visits with their treatments and payment status.

### Visits (`/visits`)
- List with date-range, treatment-type (homeopathy / phlebotomy / injected bottle) and patient name/contact filters, 15 per page.
- Create (`/visits/create`, optionally `?patient_id=`): patient, visit date, treatment checkboxes, bottle duration (only when the bottle is selected), illness description, total charge, amount paid, payment method. Creating a visit also creates its payment inside one database transaction.
- Edit updates the visit and its payment together, and keeps the patient's `is_paid` flag in sync.
- Delete removes the visit; treatments and payment are removed by foreign-key cascade.
- Show lists treatments given and payment details.

### Treatments (`/treatments`)
- List with treatment-type and visit-date filters, 15 per page.
- Detail, edit (dosage, duration, type, notes) and show pages.
- Cannot be deleted once older than 7 days.
- Deleting a treatment does not add stock back.

### Medicines (`/medicines`)
- Inventory with search, type and stock-status filters (low stock, expired), 15 per page.
- Low-stock and expired banners.
- Show page lists where the medicine has been used.
- Manual stock adjustment (`POST /medicines/{medicine}/stock`) with a reason; stock can never go below zero.
- A medicine used in any treatment cannot be deleted.

### Payments (`/payments`)
- List with status, method and date filters, 15 per page.
- Stat cards: total pending, total received, received today.
- Show and edit pages for a single payment.
- Editing adds a partial payment to `amount_paid`; the amount is capped at the outstanding balance.
- One payment per visit is enforced by a unique key on `payments.visit_id`.

### Reports (`/reports`)
- **Treatment Overview** (`/reports/overview`): date range (defaults to the current month), total visits, new patients, revenue, pending amount, visits per treatment type, daily visit trend chart, top-5 medicines, payments by method, treatments by type.
- **Medicine Inventory** (`/reports/inventory`): all medicines sorted by stock, status (low / expired / ok), usage count for the current month.
- **Pending Payments** (`/reports/pending`): unpaid payments grouped per patient with total pending, number of visits and last visit date.

### Keyboard shortcuts (`/shortcuts`)
- A reference page for browser shortcuts. The app itself registers no keyboard shortcuts.

---

## Tech stack

| Layer | Choice |
| --- | --- |
| Language | PHP 8.2+ (developed on 8.2.12) |
| Framework | Laravel 12 |
| Templating | Blade components (`<x-app-layout>`) |
| CSS | Tailwind CSS 4 via `@tailwindcss/vite` |
| JS | Vanilla JS only; Chart.js 4 from CDN (dashboard) |
| Build | Vite 6 |
| Login | One account from `.env`, bcrypt password hash, Laravel sessions |
| Database | PostgreSQL / Supabase (tested), MySQL supported by schema and date functions |
| Cache / session | `file` in the current `.env`; templates default to `database` |
| Queue | `sync` |
| Tests | PHPUnit 11 (login and example tests) |
| Code style | Laravel Pint |

The app does not use Livewire, Alpine, Vue, React, or an API layer.

---

## Quick start

```bash
# 1. Install PHP and JS dependencies
composer install
npm install

# 2. Create the environment file (Windows: copy .env.example.pg .env)
cp .env.example.pg .env

# 3. Fill in the database values in .env, then
php artisan key:generate

# 4. Create tables and sample data (DESTROYS existing data)
php artisan migrate:fresh --seed

# 5. Build front-end assets
npm run build

# 6. Run the app
php artisan serve
```

Open <http://127.0.0.1:8000>. You will be asked to sign in before any clinic page opens.

Set `CLINIC_USERNAME` and a bcrypt `CLINIC_PASSWORD_HASH` in `.env` first; see [Authentication](#authentication). If either is blank the app stays locked.

For live asset rebuilding during development, run `npm run dev` in a second terminal, or use the included script which starts the PHP server, queue listener and Vite together:

```bash
composer dev
```

---

## Configuration

Both environment templates are in the repository root:

- `.env.example` — MySQL defaults.
- `.env.example.pg` — PostgreSQL / Supabase defaults.

The settings that matter for this app:

| Variable | Purpose | Notes |
| --- | --- | --- |
| `APP_NAME` | Displayed in the sidebar | `Clinic Management` recommended |
| `APP_ENV` | `local` or `production` | |
| `APP_KEY` | Encryption key | Generate with `php artisan key:generate` |
| `APP_DEBUG` | Error detail | Must be `false` in production |
| `APP_URL` | Base URL | |
| `CLINIC_USERNAME` | Login username | Single account; set in `.env` |
| `CLINIC_PASSWORD_HASH` | Bcrypt hash of the password | Never plaintext; see [Authentication](#authentication) |
| `DB_CONNECTION` | `pgsql` or `mysql` | |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Connection | Supabase uses port `5432` |
| `DB_SCHEMA` | PostgreSQL schema | `public` |
| `DB_SSLMODE` | PostgreSQL TLS mode | `require` for Supabase |
| `DB_PERSISTENT` | Reuse the PDO connection | `true` for a remote database (see performance) |
| `SESSION_DRIVER` | `file` recommended | Database driver adds a remote round-trip per request |
| `SESSION_SECURE_COOKIE` | HTTPS-only session cookie | Set `true` in production |
| `CACHE_STORE` | `file` recommended | Used by all page caches; `database` also works |
| `QUEUE_CONNECTION` | `sync` | No background jobs are defined |
| `MAIL_MAILER` | `log` | The app sends no email |
| `VITE_APP_NAME` | App name in built assets | |

`DB_URL` is supported as an alternative to the individual `DB_*` values:

```env
DB_URL=postgresql://postgres:PASSWORD@db.PROJECT.supabase.co:5432/postgres?sslmode=require
```

Useful maintenance commands:

```bash
php artisan config:clear     # after editing .env locally
php artisan view:clear       # after editing Blade files
php artisan cache:clear      # wipe page caches and the data:version counter
php artisan optimize         # production: cache config, routes, views, events
php artisan optimize:clear   # undo the above
```

`php artisan optimize` also caches the two closure routes (`/reports`, `/shortcuts`), which Laravel 12 serializes correctly. Re-run `optimize` after deploying code or `.env` changes.

---

## Authentication

The app has exactly one account; there is no registration, user list or password-reset flow.

- Credentials live in `.env`:

  ```env
  CLINIC_USERNAME=your-username
  CLINIC_PASSWORD_HASH='$2y$12$...'
  ```

- The password is stored only as a bcrypt hash, read through `config/auth.php` (`auth.single`), so it survives `php artisan config:cache`.
- Only `GET /login` and `POST /login` are public. Every other route runs through `EnsureClinicAuthenticated` and redirects guests to `/login`.

### Change the password

```bash
php artisan tinker --execute="echo Hash::make('your-new-password');"
```

Copy the output into `CLINIC_PASSWORD_HASH` in `.env` — wrap it in single quotes so the `$` signs are not interpolated — then run `php artisan config:clear` locally or `php artisan optimize` in production.

The session token is derived from the username and password hash, so changing either one logs out every existing session immediately.

### What is protected and how

- **Route coverage:** every clinic route sits inside one middleware group; no page, report or resource route is reachable without a session.
- **CSRF:** the login and logout forms carry a CSRF token; Laravel's web middleware rejects cross-site POSTs.
- **Session fixation:** a successful login regenerates the session ID and the CSRF token.
- **Logout:** `POST /logout` invalidates the session and rotates the CSRF token.
- **Brute force:** after 5 failed attempts from one IP within a minute, sign-in is blocked with a countdown message. Attempts expire automatically.
- **No enumeration:** a wrong username and a wrong password return the same message, and the bcrypt check always runs so both paths take similar time.
- **Fail closed:** if `CLINIC_USERNAME` or `CLINIC_PASSWORD_HASH` is empty, every page redirects to login and login returns 503.
- **No secrets in the repo:** `.env` is gitignored; only empty placeholders are committed in `.env.example` and `.env.example.pg`.
- The login page sends `noindex, nofollow`.

### Production hardening

1. Serve over HTTPS and set `SESSION_SECURE_COOKIE=true`.
2. Keep `APP_DEBUG=false` and a unique `APP_KEY`.
3. Set `CLINIC_*` in the host's environment panel, not in a committed file.
4. Keep the database password, `APP_KEY` and password hash out of logs, screenshots and chat.
5. Change the password if it has ever been shared.

There is no per-user audit trail: one account means actions cannot be attributed to different people.

---

## Database schema

The five application tables use an auto-increment `id` and `created_at` / `updated_at`.

### `patients`

| Column | Type | Notes |
| --- | --- | --- |
| `name` | string | indexed |
| `age` | integer | 0–150 validated |
| `gender` | string(20) | `male`, `female`, `other` |
| `address` | text | |
| `contact` | string | indexed, max 20 validated |
| `is_paid` | boolean | default `false`, synced from payments |
| `is_regular` | boolean | default `false` |

### `visits`

| Column | Type | Notes |
| --- | --- | --- |
| `patient_id` | FK → `patients` | cascade delete, indexed |
| `visit_date` | date | indexed |
| `illness_description` | text | required |
| `is_homeopathy` | boolean | default `false` |
| `is_phlebotomy` | boolean | default `false` |
| `is_injected_bottle` | boolean | default `false` |
| `bottle_duration_days` | integer, nullable | only kept when the bottle is selected |

### `medicines`

| Column | Type | Notes |
| --- | --- | --- |
| `name` | string | |
| `type` | string(20) | `tablet`, `syrup`, `injection`, `bottle`, `other` |
| `stock_quantity` | integer | indexed; low stock means `< 5` |
| `ordered_date` | date | |
| `expiry_date` | date | indexed; must be after `ordered_date` |
| `supplier_name` | string | |

### `treatments`

| Column | Type | Notes |
| --- | --- | --- |
| `visit_id` | FK → `visits` | cascade delete, indexed |
| `medicine_id` | FK → `medicines` | restrict delete, indexed |
| `quantity_given` | integer | deducted from stock on create |
| `dosage` | string | |
| `duration_days` | integer | |
| `type_of_treatment` | string(20) | `checkup`, `dressing`, `injection`, `prescription`, `other` |
| `treatment_notes` | text, nullable | |
| `created_at` | timestamp | indexed (7-day delete rule, report ranges) |

### `payments`

| Column | Type | Notes |
| --- | --- | --- |
| `visit_id` | FK → `visits` | **unique**, cascade delete, indexed |
| `total_charge` | decimal(10,2) | |
| `amount_paid` | decimal(10,2) | |
| `payment_method` | string(20) | `cash`, `upi`, `card`, `other` |
| `is_paid` | boolean | recalculated on every save, indexed |

### Other tables

- `users`, `password_reset_tokens`, `sessions` — Laravel defaults; the login does not use the `users` table.
- `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs` — Laravel defaults, unused with the file/sync drivers.
- `vehicles` — legacy table and `Vehicle` model, not used by any screen.

### Relationships

```
Patient 1 ── * Visit 1 ── * Treatment * ── 1 Medicine
                   │
                   └── 1 Payment
```

### Indexes

`database/migrations/2026_12_12_000001_add_performance_indexes.php` adds indexes on the columns the app filters, sorts and joins on: patient name/contact, visit patient/date, medicine expiry/stock, treatment visit/medicine/created_at, payment visit/is_paid/created_at.

---

## Routes

All routes live in `routes/web.php`. Only `GET /login` and `POST /login` are public. Everything else is inside the `EnsureClinicAuthenticated` middleware group and redirects guests to `/login`.

| Method | URI | Name | Action |
| --- | --- | --- | --- |
| GET | `/login` | `login` | Sign-in form |
| POST | `/login` | `login.store` | Check credentials and start the session |
| POST | `/logout` | `logout` | End the session |
| GET | `/` | `dashboard` | Dashboard |
| GET | `/patients` | `patients.index` | Patient list |
| GET | `/patients/create` | `patients.create` | New patient form |
| POST | `/patients` | `patients.store` | Save patient |
| GET | `/patients/{patient}` | `patients.show` | Patient detail |
| GET | `/patients/{patient}/edit` | `patients.edit` | Edit form |
| PUT/PATCH | `/patients/{patient}` | `patients.update` | Update patient |
| DELETE | `/patients/{patient}` | `patients.destroy` | Delete patient |
| GET | `/visits` | `visits.index` | Visit list |
| GET | `/visits/create` | `visits.create` | New visit form |
| POST | `/visits` | `visits.store` | Save visit + payment |
| GET | `/visits/{visit}` | `visits.show` | Visit detail |
| GET | `/visits/{visit}/edit` | `visits.edit` | Edit form |
| PUT/PATCH | `/visits/{visit}` | `visits.update` | Update visit + payment |
| DELETE | `/visits/{visit}` | `visits.destroy` | Delete visit |
| GET | `/treatments` | `treatments.index` | Treatment list |
| GET | `/treatments/create` | `treatments.create` | New treatment form |
| POST | `/treatments` | `treatments.store` | Save treatment |
| GET | `/treatments/{treatment}` | `treatments.show` | Treatment detail |
| GET | `/treatments/{treatment}/edit` | `treatments.edit` | Edit form |
| PUT/PATCH | `/treatments/{treatment}` | `treatments.update` | Update treatment |
| DELETE | `/treatments/{treatment}` | `treatments.destroy` | Delete (within 7 days) |
| GET | `/medicines` | `medicines.index` | Medicine inventory |
| GET | `/medicines/create` | `medicines.create` | New medicine form |
| POST | `/medicines` | `medicines.store` | Save medicine |
| GET | `/medicines/{medicine}` | `medicines.show` | Medicine detail |
| GET | `/medicines/{medicine}/edit` | `medicines.edit` | Edit form |
| PUT/PATCH | `/medicines/{medicine}` | `medicines.update` | Update medicine |
| DELETE | `/medicines/{medicine}` | `medicines.destroy` | Delete (if unused) |
| POST | `/medicines/{medicine}/stock` | `medicines.stock.update` | Adjust stock |
| GET | `/payments` | `payments.index` | Payment list |
| GET | `/payments/create` | `payments.create` | Requires `?visit_id=` (see limitations) |
| POST | `/payments` | `payments.store` | Save payment (update-or-create per visit) |
| GET | `/payments/{payment}` | `payments.show` | Payment detail |
| GET | `/payments/{payment}/edit` | `payments.edit` | Edit form |
| PUT/PATCH | `/payments/{payment}` | `payments.update` | Add partial payment |
| DELETE | `/payments/{payment}` | `payments.destroy` | Route exists, controller method does not |
| GET | `/payments/pending` | `payments.pending` | Pending payments per patient |
| GET | `/reports` | `reports.index` | Report landing page |
| GET | `/reports/overview` | `reports.overview` | Treatment overview report |
| GET | `/reports/inventory` | `reports.inventory` | Medicine inventory report |
| GET | `/reports/pending` | `reports.pending` | Pending payments report |
| GET | `/shortcuts` | `shortcuts` | Shortcuts page |

`/payments/pending` is declared before the payments resource so it is not captured by `/payments/{payment}`.

---

## Business rules

- **One payment per visit.** Enforced by a unique index and by `Payment::updateOrCreate` in both the payment and visit controllers.
- **Paid is derived.** `Payment::saving` sets `is_paid = amount_paid >= total_charge`; the payment and visit controllers then update the patient's `is_paid` flag.
- **Partial payments.** Editing a payment adds to `amount_paid` (never replaces it) and rejects amounts above the remaining balance.
- **Visit and payment are atomic.** Creating or updating a visit writes both rows inside `DB::transaction`.
- **Stock is reduced on treatment creation** via the `Treatment::created` model event. Stock is not restored when a treatment is deleted or its quantity changed.
- **Stock cannot go negative.** Treatment creation rejects insufficient stock; manual adjustments are refused below zero.
- **Treatment delete window.** Treatments created more than 7 days ago cannot be deleted.
- **Medicine delete guard.** Medicines referenced by treatments are protected by a restrictive foreign key and a controller check.
- **Validation lives in controllers**: genders, medicine types, treatment types, payment methods and numeric ranges are whitelisted on every write.

---

## Performance and caching

The database is remote (Supabase), so the cost is round-trips, not PHP.

- **Persistent PDO.** `DB_PERSISTENT=true` reuses the PostgreSQL connection (`PDO::ATTR_PERSISTENT`), removing the TLS/handshake cost from repeated requests.
- **Fewer queries.** The dashboard replaces roughly 20 separate counts with four aggregate queries, two chart queries and two short lists. Index pages eager-load relations (`with`, `withMax`) instead of N+1 queries.
- **Page cache, 5 minutes.** List pages, reports and the dashboard are cached with keys such as `patients:index:{version}:{query-hash}` and `dashboard:index:{version}`.
- **Cache invalidation.** `AppServiceProvider` listens to `saved` and `deleted` on Patient, Visit, Medicine, Treatment and Payment and increments `data:version`. Every cache key includes that version, so any UI write makes the next page fresh.
- **Sidebar badge.** The pending-payments count is cached for 5 minutes per version and shared through a view composer.

Measured locally against Supabase: warm pages about 0.2–0.6 s; the dashboard's first load with a cold cache about 4 s. Keep the app process and cache warm for the best experience.

Caveat: query-builder mass updates/deletes bypass model events and therefore do not bump `data:version`. UI writes use model instances, so normal use stays correct. Save any record or run `php artisan cache:clear` if data ever looks 5 minutes stale.

The deliberate 5-minute staleness ceiling is marked in the code with `shortcut:` comments (dashboard and overview report).

---

## Responsive design

Tailwind defaults: `sm` 640 px, `md` 768 px, `lg` 1024 px, `xl` 1280 px.

- **Navigation.** Sidebar is fixed from `lg` up. Below that it is a slide-in panel opened by the hamburger in the top bar, with a click-to-close overlay.
- **Top bar.** "New Patient" and "New Visit" shortcuts are hidden below `sm`; each page keeps its own primary action button.
- **Page headers.** Title and action buttons wrap instead of overlapping; titles are `text-lg` on phones and `text-xl` from tablet up.
- **Tables.** Tables scroll horizontally inside their card so no column is hidden or dropped. Cell padding shrinks to `px-3` on phones.
- **Stat grids.** Dashboard stats are two columns on phones and four from `md`. Payment totals stack until `md`, then sit three across.
- **Charts.** Dashboard charts sit side by side from `lg`; the recent-visits/recent-payments tables from `xl`; the reports overview chart is full width.
- **Forms.** New Patient and New Visit use one column on phones and two or three columns from `md`, with action buttons stacked at the bottom.
- **Filters.** One column on phones, two from `sm`, all fields in one row on wide screens.
- **Pagination.** A custom view (`resources/views/vendor/pagination/tailwind.blade.php`) shows "Showing X–Y of Z" plus Previous / page numbers / Next; on phones it collapses to Previous · Page N of M · Next.
- Verified with headless Chrome at 360, 390, 768, 1024 and 1440 px: no horizontal page overflow on any route; only the intended scroll inside table cards.

---

## Seed data

`php artisan migrate:fresh --seed` creates, on the configured database:

| Table | Rows |
| --- | --- |
| patients | 5 (John Doe, Jane Smith, Robert Johnson, Michael Wilson, Emily Davis) |
| medicines | 5 (Paracetamol, Amoxicillin, Ibuprofen, Cetirizine, Omeprazole) |
| visits | 33 spread over the last 6 months |
| treatments | 71 |
| payments | 33 (one per visit, mixed paid/pending) |
| users | 1 (`test@example.com`) |

**Warning:** `migrate:fresh` drops every table first. Never run it against data you want to keep.

Seed dates follow the seeding date, so a database seeded in 2025 shows empty reports for the current month in 2026 until new visits are entered. That is expected.

---

## Testing

```bash
php artisan test
```

The repository contains Laravel's example tests plus `tests/Feature/LoginTest.php`, which covers: guest redirects, the login page, wrong username, wrong password, successful login, logout, throttling after repeated failures, and session invalidation when the password changes. Login and dashboard tests render pages, so the configured database must be reachable.

Manual smoke test after setup:

1. Open `/` while signed out; you land on the sign-in page.
2. Enter a wrong password; you get "Invalid username or password." with no hint about which field was wrong.
3. Sign in with the configured account; the dashboard loads.
4. Use **Log out** at the bottom of the sidebar; the dashboard redirects back to sign-in.
5. Create a patient; the list shows it and the show page opens.
6. Create a visit with a charge and partial payment; visit, payment and stock-related data appear.
7. Add a treatment; medicine stock decreases.
8. Edit the payment to pay the balance; status becomes paid and the patient is marked paid.
9. Open the three reports; figures match the entered data.
10. Resize to phone width; the sidebar, tables, filters, pagination and logout stay usable.

---

## Deployment

Deployment uses Docker (`Dockerfile`, PHP 8.3 + Apache): a Node stage builds the Vite assets, a Composer stage installs production dependencies, and the final image serves `public/` through Apache on Render's `$PORT`. On boot the entrypoint runs `php artisan migrate --force` and `php artisan optimize`, then Apache. `render.yaml` describes the matching free Render web service (Docker runtime, health check at `/up`):

```yaml
services:
  - type: web
    name: clinic-management
    runtime: docker
    dockerfilePath: ./Dockerfile
    dockerContext: .
    plan: free
    healthCheckPath: /up
```

Before deploying, set these secrets in the Render dashboard (they are `sync: false` in `render.yaml`, never committed): `APP_KEY` (a fixed key generated once with `php artisan key:generate`), `CLINIC_USERNAME`, `CLINIC_PASSWORD_HASH`, `DB_HOST`, `DB_USERNAME`, `DB_PASSWORD`, and `APP_URL` (your `https://clinic-management.onrender.com` URL). The blueprint already sets `APP_ENV=production`, `APP_DEBUG=false`, `DB_CONNECTION=pgsql`, `DB_SSLMODE=require`, `DB_PERSISTENT=false`, `SESSION_DRIVER=file`, `SESSION_SECURE_COOKIE=true`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`, and stderr logging.

Notes:

1. For Supabase, use the Session pooler host on port 5432 (or the direct `db.<project>.supabase.co` host if your project has IPv4 enabled). `DB_PERSISTENT=false` is deliberate: persistent PDO connections exhaust poolers.
2. Render Free has an ephemeral filesystem; file sessions and cache are lost on redeploy/restart (you will be signed out), and the first request after sleep is slow. Patient/payment data lives in Supabase, not the container.
3. Migrations run on every container start with `--force` only — no seeding, no `migrate:fresh`. Safe here because the free plan runs a single instance.
4. Serve over HTTPS (Render terminates TLS) with `SESSION_SECURE_COOKIE=true` already set by the blueprint.

The `.vercel/` folder contains only project metadata; no serverless PHP configuration is committed, so Vercel is not a supported deployment path as-is.

---

## Project structure

```
app/
  Http/Controllers/      Dashboard, Patient, Visit, Treatment, Medicine, Payment, Report, Login
  Http/Middleware/       EnsureClinicAuthenticated — guards every page except login
  Models/                Patient, Visit, Medicine, Treatment, Payment, User, Vehicle (unused)
  Providers/             AppServiceProvider — cache version bump + sidebar badge composer
database/
  migrations/            Schema + performance indexes
  seeders/               Sample patients, medicines, visits, treatments, payments
resources/
  css/app.css            Tailwind 4 entry point
  js/app.js              Bootstrap only; page scripts are inline
  views/
    auth/login.blade.php    Sign-in page
    components/
      app-layout.blade.php   Shell: sidebar (with logout), top bar, flash messages, @stack('scripts')
    dashboard.blade.php
    patients/ visits/ medicines/ treatments/ payments/
    reports/                    index, overview, inventory, pending
    shortcuts.blade.php
    vendor/pagination/tailwind.blade.php   Custom pagination
routes/
  web.php                All application routes
config/
  auth.php               Single-user credential from .env
  database.php           pgsql options incl. DB_PERSISTENT
tests/                   Login tests + PHPUnit examples
```

Other root files: `POSTGRESQL_MIGRATION_GUIDE.md`, `TECHNICAL_AUDIT_REPORT.md`, `REFACTORING_SUMMARY.md`, `render.yaml`, `phpunit.xml`.

---

## Troubleshooting

| Symptom | Cause / fix |
| --- | --- |
| `could not translate host name ... supabase.co` | DNS/network dropped. Check the connection, retry; the app recovers on reload. |
| A page is slow on first load | Each query is a ~240 ms round-trip to Supabase. Confirm `DB_PERSISTENT=true`, keep the file cache warm, and check `storage/logs/laravel.log` for repeated queries. |
| Reports show zeros | The overview defaults to the current month; seed data may be older. Pick a date range that contains data. |
| A just-added record is missing from a list | Cache staleness is capped at 5 minutes; saving any record bumps the version. Clear with `php artisan cache:clear` in an emergency. |
| Styles missing after editing views/CSS | Run `npm run build` (or `npm run dev`) and hard-refresh. |
| Config changes have no effect in production | Cached config/routes: run `php artisan optimize:clear`, then `php artisan optimize`. |
| 500 on a form save | Check `storage/logs/laravel.log`; the visit page logs the failing request payload. |
| Every page redirects to `/login` | Expected when signed out. Sign in with `CLINIC_USERNAME` and the password matching `CLINIC_PASSWORD_HASH`. |
| Login rejects the correct password | The hash must be a bcrypt hash, not plaintext, and wrapped in single quotes in `.env`. After editing, run `php artisan config:clear` (or `php artisan optimize` in production). |
| `503 Login is not configured` | `CLINIC_USERNAME` or `CLINIC_PASSWORD_HASH` is blank. Set both and clear the config cache. |
| "Too many attempts" | Five failed logins in a minute lock that IP for up to 60 seconds; wait and retry. |

---

## Known limitations

These are real, current behaviours — not aspirational features.

- **Single shared account.** One username/password configured in `.env`; there is no user management, roles, registration, password reset or audit trail. Changing the hash signs every session out.
- **`/payments/create` is not usable.** The payment list's "New Payment" button opens it, but without `?visit_id=` the controller returns 404, and with it the form errors on a missing `$visits` variable. Payments are created with a visit or edited from an existing payment.
- **`DELETE /payments/{payment}` has no controller method.** The resource route exists, but there is no UI and calling it returns 500.
- **Treatment creation form and controller disagree.** The form posts `medicines[...]` rows, while `TreatmentController@store` validates a single `medicine_id`, so that form does not save.
- **Dashboard monthly chart** groups visits by month in ascending order and takes the first six groups, not the most recent six.
- **Timezone is UTC.** `config/app.php` sets `'timezone' => 'UTC'`, so "today" and report boundaries follow UTC rather than local clinic time.
- **Cache staleness up to 5 minutes** for lists, reports and the dashboard when writes bypass model events; normal UI writes invalidate immediately.
- **Seed dates are relative to seeding time**, so reports for the current month may be empty on an older database.
- **No PDF/CSV export, no appointments, no prescriptions printing, no multi-user roles.**
- **`Vehicle` model and `vehicles` table are unused leftovers.**
- **MySQL is supported by the schema and driver-specific queries but is not exercised by tests.** PostgreSQL/Supabase is the tested path.

---

## Related documents

- `POSTGRESQL_MIGRATION_GUIDE.md` — moving the app from MySQL to PostgreSQL/Supabase.
- `TECHNICAL_AUDIT_REPORT.md` — historical audit of the codebase.
- `REFACTORING_SUMMARY.md` — historical refactoring notes.

---

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT). This repository does not include a separate LICENSE file.
