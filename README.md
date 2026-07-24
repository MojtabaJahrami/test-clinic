# کلینیک سلامت (Clinic)

> سیستم هوشمند نوبت‌دهی و مدیریت کلینیک — Laravel 12 + Filament 5 + Livewire 4

[![PHP](https://img.shields.io/badge/PHP-%5E8.2-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![Filament](https://img.shields.io/badge/Filament-5-F59E0B)](https://filamentphp.com/)
[![Livewire](https://img.shields.io/badge/Livewire-4-FB70A9?logo=livewire&logoColor=white)](https://livewire.laravel.com/)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

---

## 🚀 Quick Start (Fully Working Demo)

Run these commands in order to get a working clinic system with demo data in under 5 minutes. Tested with **PHP 8.4**, **MySQL**, and **Node 22**.

### Prerequisites

- PHP ≥ 8.2 with extensions: `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `mbstring`, `openssl`, `pdo`, `tokenizer`, `xml`
- Composer ≥ 2.0
- Node.js ≥ 18 and npm ≥ 9
- MySQL 8+ / MariaDB 10+ (or SQLite — see note below)

### Step-by-step setup

```bash
# 1. Install PHP dependencies
composer install

# 2. Configure environment
cp .env.example .env
php artisan key:generate
#   → Then edit .env for your DB (see below)

# 3. Publish vendor migrations (REQUIRED — fixes "no such table" errors)
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan vendor:publish --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider" --tag="medialibrary-migrations"
php artisan vendor:publish --provider="Spatie\Activitylog\ActivitylogServiceProvider" --tag="activitylog-migrations"
php artisan notifications:table

# 4. Create database and migrate
#    MySQL:
mysql -u root -e "CREATE DATABASE IF NOT EXISTS clinic CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate --force

# 5. Seed demo data (6 specialties, 5 doctors, 8 patients, 32 appointments, 17 reviews)
php artisan db:seed --force
#    → Or rebuild from scratch: php artisan migrate:fresh --seed --force

# 6. Build frontend assets (public website CSS/JS)
npm install
npm run build

# 7. Publish Filament admin panel assets (REQUIRED for /admin styling)
php artisan filament:assets

# 8. Create storage symlink (for medical document uploads)
php artisan storage:link

# 9. Start the development server
php artisan serve
```

### `.env` database configuration

**MySQL (recommended for full features):**

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clinic
DB_USERNAME=root
DB_PASSWORD=
```

> ⚠️ **Important:** Ensure there are NO leading spaces before `DB_PORT`, `DB_DATABASE`, etc. in `.env`. Leading whitespace breaks Laravel's parser.

**SQLite (zero-config alternative):**

```env
DB_CONNECTION=sqlite
# DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD are ignored
```

### Demo accounts

After seeding, log in with any of these accounts. The password for **all** demo users is `password`:

| Role | Email | Mobile | Filament Access |
|------|-------|--------|-----------------|
| 🛡️ Admin | `admin@clinic.test` | `09120000000` | ✅ `/admin` |
| 📋 Secretary | `secretary@clinic.test` | `09120000001` | ✅ `/admin` |
| 🩺 Nurse | `nurse@clinic.test` | `09120000002` | ✅ `/admin` |
| 👨‍⚕️ Doctor | `doctor0@clinic.test` … `doctor4@clinic.test` | `099120000010`+ | ✅ `/admin` |
| 👤 Patient | `patient0@clinic.test` … `patient7@clinic.test` | `099130000010`+ | ❌ Public site only |

### URLs

| URL | Description |
|-----|-------------|
| http://localhost:8000 | 🏠 Public website (home, doctors, waiting room, FAQ, contact) |
| http://localhost:8000/admin | 🔐 Filament admin panel (login required) |
| http://localhost:8000/admin/login | 🔑 Admin login page |

### All-in-one dev command

For ongoing development, use the bundled concurrent server (runs Laravel, queue worker, log tail, and Vite together):

```bash
composer dev
```

### Troubleshooting quick fixes

| Symptom | Fix |
|---------|-----|
| `Trait "Spatie\Activitylog\Traits\LogsActivity" not found` | Use the new namespace `Spatie\Activitylog\Models\Concerns\LogsActivity` (v5.0+) |
| `SQLSTATE: no such table: notifications` | Run `php artisan notifications:table && php artisan migrate` |
| `SQLSTATE: no such table: roles` | Run `php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"` then migrate |
| Login form does nothing / 419 error | Run `php artisan key:generate` and clear cookies |
| Blank page with 500 | Check `storage/logs/laravel.log`; run `php artisan optimize:clear` |
| CSS/JS not loading | Run `npm run build` (or `npm run dev` for live reload) |
| Admin panel `/admin` has no styling (plain HTML) | Run `php artisan filament:assets` to publish Filament CSS/JS/fonts |
| Admin panel 404 for `/css/filament/*`, `/js/filament/*` | Same fix — `php artisan filament:assets` (required after `composer install`) |

---

## 📑 Table of Contents

- [🚀 Quick Start (Fully Working Demo)](#-quick-start-fully-working-demo) — *start here*
- [📋 Overview](#-overview)
- [✨ Features](#-features)
- [🛠 Tech Stack](#-tech-stack)
- [🏗 Architecture](#-architecture)
- [📁 Folder Structure](#-folder-structure)
- [📦 Installation](#-installation)
- [⚙️ Configuration](#️-configuration)
- [🗄 Database](#-database)
- [🔐 Authentication & Authorization](#-authentication--authorization)
- [🎛 Admin Panel (Filament)](#-admin-panel-filament)
- [🌐 API](#-api)
- [💻 Development](#-development)
- [🚀 Deployment](#-deployment-1)
- [🔒 Security](#-security)
- [⚡ Performance](#-performance)
- [🧪 Testing](#-testing)
- [📏 Coding Standards](#-coding-standards)
- [📚 Dependencies](#-dependencies)
- [🔑 Environment Variables](#-environment-variables)
- [🗺 Roadmap](#-roadmap)
- [⚠️ Known Issues](#️-known-issues)
- [🤝 Contributing](#-contributing)
- [📄 License](#-license)
- [🙏 Credits](#-credits)

---

## 📋 Overview

**کلینیک سلامت** (branded in the public UI as *Health Clinic*) is a full-stack clinic management and appointment scheduling system built for Persian (RTL) healthcare workflows. It combines a patient-facing website with a Filament-powered admin panel for staff operations.

### What it is

A monolithic Laravel application that manages doctors, patients, appointments, payments, medical records, triage, reviews, and operational dashboards — with Jalali calendar support and Iranian payment gateway integration.

### Why it exists

To replace manual or fragmented clinic workflows (phone bookings, paper records, ad-hoc scheduling) with a centralized system that automates slot calculation, notifications, billing, and staff coordination.

### Problem it solves

| Problem | Solution |
|---------|----------|
| Double-booking and schedule conflicts | `SlotService` + `NoOverlappingAppointment` rule |
| Staff coordination (triage, vitals) | Filament triage widget + nurse notifications |
| Patient communication | Email, SMS (Kavenegar), and database notifications |
| Revenue tracking | Payments, transactions, weekly income chart |
| Doctor availability complexity | Weekly schedules + per-day overrides |

### Target users

| Role | Access |
|------|--------|
| **Admin** | Full Filament panel access |
| **Secretary** | Appointment & patient management |
| **Doctor** | Own appointments, medical notes |
| **Nurse** | Triage queue, vital signs |
| **Patient** | Public site (doctors, waiting room); no Filament access |
| **Guest** | Browse doctors, view waiting room |

### Key features (summary)

- Smart appointment slot engine with overlap prevention
- Filament admin panel at `/admin`
- Public RTL website (Livewire)
- Online payments via Zarinpal (Shetabit Payment)
- SMS reminders & notifications
- Medical documents (Spatie Media Library)
- Activity logging on appointments
- Recurring appointment patterns (service layer)
- Waiting list with auto-notification on cancellation

---

## ✨ Features

### 🏥 Appointment Management

- Create, edit, complete, cancel, and reschedule appointments
- Dynamic slot picker based on doctor schedule and existing bookings
- Guest booking support (`guest_name`, `guest_mobile`)
- Appointment statuses: Pending, Confirmed, Completed, Cancelled
- 24-hour cancellation/reschedule policy (`MinTimeBeforeCancel`)
- Recurring patterns (daily/weekly) via `RecurringService`
- Activity log on status changes (Spatie Activity Log)

### 👨‍⚕️ Doctor Management

- Doctor profiles linked to users and specialties
- Weekly schedules with configurable slot duration
- Schedule overrides (holidays / extra shifts)
- Visit fee, bio, license number
- Cached average rating and review count
- Relation managers: schedules, overrides, appointments, reviews

### 👥 Patient Management

- Patient profiles with medical history, insurance, blood group
- Global search by name, mobile, national code
- Medical documents (polymorphic)
- Appointment history

### 💳 Payments & Billing

- Payment methods: Cash, Card, Online
- Online gateway integration (Zarinpal default via Shetabit)
- Payment callback route: `GET /payment/callback`
- Transaction tracking with gateway reference (Authority)
- Record payments on visit completion
- Discount support per appointment
- Weekly income chart widget

### 🩺 Clinical Operations

- Triage queue widget for today's confirmed appointments without vitals
- Vital signs: blood pressure, temperature, weight, blood sugar
- Medical documents: lab, imaging, prescription, letter, other
- File uploads: PDF, JPEG, PNG, DICOM (Spatie Media Library)

### ⭐ Reviews & Ratings

- Post-visit review requests (notification)
- Admin approval workflow (`is_approved`)
- Automatic doctor rating recalculation (observer)

### 📋 Waiting List

- Priority-based queue per doctor and preferred date
- Auto-notify first patient when an appointment is cancelled

### 🔔 Notifications

| Notification | Channels |
|--------------|----------|
| `AppointmentBooked` | Database, Mail, SMS |
| `AppointmentReminder` | Database, Mail, SMS |
| `AppointmentCancelled` | Database, Mail, SMS |
| `ReviewRequest` | Database, Mail, SMS |
| `TriageRequest` | Database |
| `WaitingListSlotOpened` | Database, Mail, SMS |

- Daily scheduled reminder: `appointments:remind` at 10:00

### 🌐 Public Website (Livewire)

| Route | Page |
|-------|------|
| `/` | Home — specialties, top doctors |
| `/doctors` | Doctor list with search & specialty filter |
| `/doctors/{doctorProfile}` | Doctor profile & available slots |
| `/waiting-room` | Today's confirmed appointments display |
| `/contact` | Contact page |
| `/faq` | FAQ page |

### 📊 Dashboard & Analytics

- **TodayStatsWidget** — today's appointments, completed count, income, active doctors
- **WeeklyIncomeChart** — 7-day revenue line chart (Jalali labels)
- **TriageQueueWidget** — live triage table with inline vital sign recording

### 🔐 Authentication & Authorization

- Session-based Filament login at `/admin/login`
- Role enum on `users.role` column
- `AppointmentPolicy` for view/update/cancel/reschedule
- Spatie Permission trait on User (package installed; see [Known Issues](#-known-issues))
- Filament Shield package installed (not yet configured in panel)

### 📅 Localization

- Persian (Farsi) UI labels throughout admin and public site
- RTL layout (`dir="rtl"`, Vazirmatn font in Filament)
- Jalali date formatting via `morilog/jalali` and `App\Support\Jalali`

---

## 🛠 Tech Stack

### Backend

| Technology | Version |
|------------|---------|
| PHP | ^8.2 (tested with 8.4.21) |
| Laravel | ^12.0 (v12.64.0) |
| Livewire | ^4.0 (v4.3.3) |

### Admin Panel

| Technology | Version |
|------------|---------|
| Filament | ^5.0 (v5.7.1) |
| Filament Shield | ^4.2 (v4.2.0) — installed, not configured |
| Heroicons | via Filament / Blade UI Kit |

### Frontend

| Technology | Version |
|------------|---------|
| Tailwind CSS | ^4.0.0 |
| Vite | ^7.0.7 |
| Laravel Vite Plugin | ^2.0.0 |
| Axios | ^1.11.0 |
| Alpine.js | bundled with Livewire |

### Database

| Technology | Notes |
|------------|-------|
| SQLite | Default in `.env.example` |
| MySQL / MariaDB / PostgreSQL | Supported via Laravel |

### Packages & Libraries

| Package | Version | Purpose |
|---------|---------|---------|
| spatie/laravel-permission | ^7.4 (v7.4.2) | Roles & permissions |
| spatie/laravel-activitylog | ^5.0 (v5.0.0) | Appointment audit trail |
| spatie/laravel-medialibrary | ^11.23 (v11.23.2) | Medical document files |
| bezhansalleh/filament-shield | ^4.2 (v4.2.0) | Filament permission UI |
| shetabit/payment | ^6.4 (v6.4.0) | Payment facade |
| shetabit/multipay | ^2.10 (v2.10.1) | Multi-gateway drivers (Zarinpal, etc.) |
| morilog/jalali | ^3.5 (v3.5.0) | Jalali calendar |
| maatwebsite/excel | ^3.1 (v3.1.69) | Excel export — **not used in app code yet** |

### Caching & Queue

| Driver | Default (`.env.example`) |
|--------|--------------------------|
| Cache | `database` |
| Session | `database` |
| Queue | `database` |

Redis is configured but optional (`REDIS_*` env vars).

### Storage

| Disk | Default |
|------|---------|
| Local | `FILESYSTEM_DISK=local` |
| AWS S3 | Optional (`AWS_*` env vars) |

### Testing

| Tool | Version |
|------|---------|
| Pest | v3.8.7 |
| PHPUnit | ^11.5.50 |
| Laravel Pint | v1.29.3 |

### Build Tools

| Tool | Version |
|------|---------|
| Composer | 2.10.0+ |
| Node.js | 22.x (tested v22.18.0) |
| npm | 10.x (tested v10.9.3) |
| Concurrently | ^9.0.1 |

### Deployment

- **Laravel Sail** included as dev dependency — no project `docker-compose.yml` present
- Health check endpoint: `GET /up`

---

## 🏗 Architecture

The application follows Laravel's layered architecture with domain logic concentrated in **Services**, side effects in **Observers**, and authorization in **Policies**.

```text
┌─────────────────────────────────────────────────────────────┐
│                     Public Layer (Livewire)                  │
│  Home · DoctorList · DoctorShow · WaitingRoom · Contact   │
└──────────────────────────┬──────────────────────────────────┘
                           │
┌──────────────────────────▼──────────────────────────────────┐
│                  Admin Layer (Filament v5)                   │
│  Resources · Widgets · Relation Managers · Actions           │
└──────────────────────────┬──────────────────────────────────┘
                           │
┌──────────────────────────▼──────────────────────────────────┐
│                    Domain / Application                      │
│  Services · Rules · Enums · Observers · Notifications       │
└──────────────────────────┬──────────────────────────────────┘
                           │
┌──────────────────────────▼──────────────────────────────────┐
│                      Eloquent Models                         │
│  User · DoctorProfile · PatientProfile · Appointment · …    │
└──────────────────────────┬──────────────────────────────────┘
                           │
┌──────────────────────────▼──────────────────────────────────┐
│              Database (SQLite / MySQL / PostgreSQL)          │
└─────────────────────────────────────────────────────────────┘
```

### Application layers

| Layer | Location | Responsibility |
|-------|----------|----------------|
| **HTTP** | `app/Http/Controllers/` | Payment callback only |
| **Livewire** | `app/Livewire/` | Public-facing pages |
| **Filament** | `app/Filament/` | Admin CRUD, widgets, relation managers |
| **Services** | `app/Services/` | Slot calculation, payments, waiting list, recurring |
| **Models** | `app/Models/` | Eloquent entities & relationships |
| **Policies** | `app/Policies/` | Authorization (`AppointmentPolicy`) |
| **Observers** | `app/Observers/` | Side effects on create/update/delete |
| **Notifications** | `app/Notifications/` | Multi-channel patient/staff alerts |
| **Rules** | `app/Rules/` | Custom validation (overlap, cancel window) |
| **Enums** | `app/Enums/` | Typed domain values with Persian labels |
| **Support** | `app/Support/` | Jalali helpers, Slot value object |
| **Forms** | `app/Forms/Components/` | Custom Filament Jalali date picker |
| **Console** | `app/Console/Commands/` | Scheduled appointment reminders |
| **Providers** | `app/Providers/` | Observer/policy registration, Filament panel |

### Not present in this codebase

- `app/Actions/` — not used
- `app/Jobs/` — not used (notifications use `Queueable` trait; queue driver configurable)
- `app/Events/` — not used
- `app/Http/Middleware/` — no custom middleware (Laravel 12 default stack)
- `routes/api.php` — no REST API

### How components work together

1. **Booking flow (admin):** Secretary selects doctor → `SlotService` computes free slots → `NoOverlappingAppointment` validates → `AppointmentObserver` notifies patient.
2. **Cancellation flow:** Status → Cancelled → `WaitingListService` notifies next waiting patient.
3. **Payment flow:** `PaymentGatewayService::pay()` creates transaction → redirects to gateway → `PaymentCallbackController` verifies → confirms appointment.
4. **Triage flow:** Confirmed same-day appointment → nurses receive `TriageRequest` → vitals recorded via dashboard widget.
5. **Review flow:** Visit completed → `ReviewRequest` sent → approved review triggers `ReviewObserver` → doctor rating updated.

---

## 📁 Folder Structure

```text
clinic/
├── app/
│   ├── Console/Commands/          # Artisan commands (appointment reminders)
│   ├── Enums/                     # Role, AppointmentStatus, PaymentMethod, etc.
│   ├── Filament/
│   │   ├── Resources/             # Appointment, DoctorProfile, PatientProfile
│   │   └── Widgets/               # Stats, income chart, triage queue
│   ├── Forms/Components/          # JalaliDatePicker
│   ├── Http/Controllers/          # PaymentCallbackController
│   ├── Livewire/                  # Public website components
│   ├── Models/                    # Eloquent models (14 domain models)
│   ├── Notifications/             # Mail, SMS, database notifications
│   │   └── Channels/              # SmsChannel (Kavenegar)
│   ├── Observers/                 # Appointment, Review, WaitingList
│   ├── Policies/                  # AppointmentPolicy
│   ├── Providers/
│   │   └── Filament/              # AdminPanelProvider
│   ├── Rules/                     # Validation rules
│   ├── Services/                  # Business logic
│   └── Support/                   # Jalali, Slot helpers
├── bootstrap/
│   ├── app.php                    # Application bootstrap (web routes only)
│   └── providers.php              # Service providers
├── config/                        # Laravel config (auth, cache, queue, etc.)
├── database/
│   ├── factories/                 # UserFactory
│   ├── migrations/                # 18 migrations (domain + Laravel defaults)
│   └── seeders/                   # DatabaseSeeder (minimal)
├── public/                        # Web root
├── resources/
│   ├── css/app.css                # Tailwind CSS v4 entry
│   ├── js/app.js                  # Vite JS entry
│   └── views/
│       ├── components/ui/         # Blade UI components (button, card, star-rating)
│       ├── layouts/guest.blade.php
│       └── livewire/              # Livewire page templates
├── routes/
│   ├── web.php                    # Public + payment callback routes
│   └── console.php                # Scheduled tasks
├── storage/                       # Logs, cache, uploads, sessions
├── tests/
│   ├── Feature/                   # Policy, validation tests
│   └── Unit/                      # SlotService tests
├── composer.json
├── package.json
├── phpunit.xml
├── vite.config.js
└── README.md
```

### Folder explanations

| Folder | Description |
|--------|-------------|
| `app/Filament/Resources/` | Auto-discovered Filament CRUD resources with nested Pages and RelationManagers |
| `app/Services/` | Core business logic isolated from UI |
| `app/Livewire/` | Patient-facing SPA-like pages with `#[Layout]` and `wire:navigate` |
| `database/migrations/` | Domain schema dated `2025_01_01_*` plus Laravel defaults |
| `resources/views/components/ui/` | Reusable Tailwind Blade components for public site |

---

## 📦 Installation

### Requirements

| Requirement | Version |
|-------------|---------|
| PHP | ≥ 8.2 |
| Composer | ≥ 2.0 |
| Node.js | ≥ 18 (20+ recommended) |
| npm | ≥ 9 |
| Database | SQLite, MySQL 8+, MariaDB 10+, or PostgreSQL 13+ |

**Required PHP extensions:** `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `json`, `mbstring`, `openssl`, `pdo`, `tokenizer`, `xml`

> 💡 **See [Quick Start](#-quick-start-fully-working-demo) above for the fastest path to a working demo** — including demo accounts and troubleshooting.

### Quick setup (Composer script)

```bash
git clone <repository-url> clinic
cd clinic
composer setup
```

The `composer setup` script runs: `composer install` → copy `.env` → `key:generate` → `migrate` → `npm install` → `npm run build`.

> ⚠️ The `composer setup` script does **not** publish vendor migrations (Permission, MediaLibrary, ActivityLog, Notifications), Filament assets, or run the seeder. Run the [Quick Start](#-quick-start-fully-working-demo) steps 3–8 after `composer setup` to get a fully functional system.

### Manual installation

```bash
# 1. Clone
git clone <repository-url> clinic
cd clinic

# 2. PHP dependencies
composer install

# 3. Environment
cp .env.example .env
php artisan key:generate

# 4. Database
# For SQLite (default):
touch database/database.sqlite
php artisan migrate

# For MySQL — update .env first:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=clinic
# DB_USERNAME=root
# DB_PASSWORD=

# 5. Storage link
php artisan storage:link

# 6. Frontend assets (public website)
npm install
npm run build

# 7. Filament admin panel assets (REQUIRED — without this /admin has no styling)
php artisan filament:assets
```

### Filament & package migrations

Several installed packages require published migrations before full functionality:

```bash
# Spatie Permission (roles/permissions tables)
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"

# Spatie Media Library (file uploads)
php artisan vendor:publish --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider" --tag="medialibrary-migrations"

# Spatie Activity Log
php artisan vendor:publish --provider="Spatie\Activitylog\ActivitylogServiceProvider" --tag="activitylog-migrations"

# Database notifications (required for notification channel)
php artisan notifications:table
php artisan migrate

# Payment gateway config
php artisan vendor:publish --provider="Shetabit\Payment\PaymentServiceProvider"

# Filament Shield (optional — package installed but not registered)
php artisan vendor:publish --tag=filament-shield-config
php artisan shield:install
php artisan migrate
```

### Seed demo data

The `DatabaseSeeder` creates a complete demo dataset:

```bash
# Seed into an existing database
php artisan db:seed --force

# Or rebuild the database from scratch and seed
php artisan migrate:fresh --seed --force
```

**What the seeder creates:**

| Entity | Count | Examples |
|--------|-------|---------|
| Specialties | 6 | قلب و عروق، اکلینیکی، ارتوپدی، کودکان، چشم پزشکی، پوست و مو |
| Users (admin/secretary/nurse) | 3 | `admin@clinic.test`, `secretary@clinic.test`, `nurse@clinic.test` |
| Doctors | 5 | دکتر سارا محمدی، دکتر علی رضایی، دکتر مریم حسینی، … |
| Patients | 8 | محمد رحیمی، فاطمه نوری، رضا قاسمی، … |
| Weekly schedules | ~55 | Sat–Thu, morning + evening shifts, 15-min slots |
| Appointments | ~15 | Mix of upcoming (confirmed) and past (completed) |
| Reviews | ~17 | Approved patient reviews with auto-recalculated ratings |

> **All demo accounts use the password `password`.** See [Demo accounts](#demo-accounts) for the full list.

### Create admin user manually

If you need to create an admin without running the full seeder:

```bash
php artisan tinker
```

```php
\App\Models\User::create([
    'name'      => 'Admin',
    'mobile'    => '09120000000',
    'email'     => 'admin@clinic.test',
    'password'  => bcrypt('password'),
    'role'      => 'admin',
    'is_active' => true,
]);
```

> **Note:** `mobile` is required and unique. The bundled `DatabaseSeeder` now sets mobile for all users.

### Development server

```bash
# All-in-one dev environment (server + queue + logs + vite)
composer dev
```

Or run individually:

```bash
php artisan serve          # http://localhost:8000
php artisan queue:listen   # Process queued notifications
npm run dev                # Vite HMR
```

| URL | Description |
|-----|-------------|
| `http://localhost:8000` | Public website |
| `http://localhost:8000/admin` | Filament admin panel |

### Production

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build

php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force

# Set permissions (Linux)
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

Run a queue worker in production:

```bash
php artisan queue:work --tries=3
```

Schedule the reminder command via cron:

```cron
* * * * * cd /path/to/clinic && php artisan schedule:run >> /dev/null 2>&1
```

---

## ⚙️ Configuration

### Core `.env` variables

See the [Environment Variables](#-environment-variables) table below.

### Mail

Default mailer is `log` (`.env.example`). Configure for production:

```env
MAIL_MAILER=smtp
MAIL_HOST=mail.example.com
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS="noreply@clinic.test"
MAIL_FROM_NAME="کلینیک سلامت"
```

### Queue

```env
QUEUE_CONNECTION=database   # or redis in production
```

Run `php artisan queue:listen` or configure Supervisor.

### Cache

```env
CACHE_STORE=database   # or redis
```

`ClinicSetting` model uses `Cache::rememberForever()` for key-value settings.

### Filesystem

```env
FILESYSTEM_DISK=local
```

Medical documents are stored via Spatie Media Library on the default disk.

### Broadcasting

```env
BROADCAST_CONNECTION=log
```

Real-time features are not implemented; broadcasting uses the log driver.

### Payment gateway

After publishing Shetabit config (`config/payment.php`):

```env
# Example for Zarinpal — exact keys depend on published config
ZARINPAL_MERCHANT_ID=your-merchant-id
```

Default gateway in code: `config('payment.default', 'zarinpal')`.

### SMS (Kavenegar)

Used by `SmsChannel` but **not documented in `.env.example`**. Add to `.env` and `config/services.php`:

```env
KAVENEGAR_API_KEY=your-api-key
KAVENEGAR_SENDER=your-sender-number
```

```php
// config/services.php
'kavenegar' => [
    'key'    => env('KAVENEGAR_API_KEY'),
    'sender' => env('KAVENEGAR_SENDER'),
],
```

---

## 🗄 Database

### Entity relationship overview

```text
users ──┬── doctor_profiles ──┬── schedules
        │                     ├── schedule_overrides
        │                     ├── appointments ──┬── payments
        │                     │                  ├── transactions
        │                     │                  ├── vital_signs
        │                     │                  ├── reviews
        │                     │                  └── medical_documents (morph)
        │                     ├── waiting_lists
        │                     └── reviews
        │
        └── patient_profiles ──┬── appointments
                                 ├── waiting_lists
                                 ├── reviews
                                 └── medical_documents (morph)

specialties ── doctor_profiles
recurring_patterns ── appointments
clinic_settings (key-value)
```

### Major tables

| Table | Purpose |
|-------|---------|
| `users` | Authentication; roles via `role` enum column |
| `specialties` | Medical specialties |
| `doctor_profiles` | Doctor extended profile |
| `patient_profiles` | Patient medical record header |
| `schedules` | Weekly recurring doctor availability |
| `schedule_overrides` | Per-date availability exceptions |
| `appointments` | Core booking entity |
| `recurring_patterns` | Template for series bookings |
| `waiting_lists` | Patient queue for full dates |
| `payments` | Payment records per appointment |
| `transactions` | Online gateway transaction log |
| `vital_signs` | One record per appointment |
| `medical_documents` | Polymorphic document metadata |
| `reviews` | Patient ratings (one per appointment) |
| `clinic_settings` | Key-value clinic configuration |
| `cache`, `jobs`, `sessions` | Laravel infrastructure |

### Migration summary

| Migration | Creates / Modifies |
|-----------|-------------------|
| `0001_01_01_000000_create_users_table` | users, password_reset_tokens, sessions |
| `0001_01_01_000001_create_cache_table` | cache, cache_locks |
| `0001_01_01_000002_create_jobs_table` | jobs, job_batches, failed_jobs |
| `2025_01_01_000001_update_users_table` | Adds mobile, national_code, role, avatar, is_active |
| `2025_01_01_000002` – `000015` | Full domain schema (see table above) |

---

## 🔐 Authentication & Authorization

### Authentication

- **Guard:** `web` (session-based)
- **Provider:** Eloquent (`App\Models\User`)
- **Filament login:** `/admin/login`
- **Panel access:** `User::canAccessPanel()` — active users with role ≠ `patient`

### Authorization model

The app uses a **dual approach**:

1. **Role enum** (`users.role`) — primary authorization mechanism
2. **Spatie Permission** — `HasRoles` trait on User; migrations **not published**
3. **Filament Shield** — installed in `composer.json`; **not registered** in `AdminPanelProvider`

### Roles

| Role | Value | Filament Access | Label (FA) |
|------|-------|-----------------|------------|
| Admin | `admin` | ✅ | مدیر کلینیک |
| Doctor | `doctor` | ✅ | پزشک |
| Secretary | `secretary` | ✅ | منشی |
| Nurse | `nurse` | ✅ | پرستار |
| Patient | `patient` | ❌ | بیمار |

### Policies

**`AppointmentPolicy`** (`app/Policies/AppointmentPolicy.php`):

| Ability | Admin | Secretary | Doctor | Nurse | Patient |
|---------|-------|-----------|--------|-------|---------|
| `viewAny` | ✅ | ✅ | ✅ | ✅ | ❌ |
| `view` | ✅ | ✅ | Own only | ✅ | Own only |
| `update` | ✅ | ✅ | Own only | ❌ | ❌ |
| `cancel` | ✅ | ✅ | ❌ | ❌ | Own + 24h rule |
| `reschedule` | ✅ | ✅ | ❌ | ❌ | Own + 24h rule |

Registered in `AppServiceProvider` via `Gate::policy()`.

---

## 🎛 Admin Panel (Filament)

### Panel configuration

| Setting | Value |
|---------|-------|
| Panel ID | `admin` |
| Path | `/admin` |
| Font | Vazirmatn |
| Primary color | `#1E4A7A` |
| Discovery | Auto-discover Resources, Pages, Widgets |

### Resources

| Resource | Navigation Group | Relation Managers |
|----------|-----------------|-------------------|
| **AppointmentResource** | نوبت‌دهی | Payments, VitalSigns, MedicalDocuments |
| **DoctorProfileResource** | مدیریت درمانی | Schedules, ScheduleOverrides, Appointments, Reviews |
| **PatientProfileResource** | مدیریت کاربران | Appointments, MedicalDocuments |

### Custom table/form actions (Appointments)

- **Complete visit** — set medical notes, record cash payment
- **Cancel** — with cancellation reason
- **Reschedule** — pick new date/slot with overlap validation

### Widgets (Dashboard)

| Widget | Type | Description |
|--------|------|-------------|
| `TodayStatsWidget` | StatsOverview | Today's metrics |
| `WeeklyIncomeChart` | Chart (line) | 7-day revenue |
| `TriageQueueWidget` | Table | Live triage with inline vitals form |

### Not yet implemented in Filament

- Specialty CRUD
- Waiting list management
- Recurring pattern management
- Clinic settings UI
- Review moderation resource
- Filament Shield roles/permissions UI

---

## 🌐 API

**No REST API is implemented.** There is no `routes/api.php` and no API controllers.

The only non-Livewire HTTP endpoint:

| Method | URI | Handler | Purpose |
|--------|-----|---------|---------|
| `GET` | `/payment/callback` | `PaymentCallbackController` | Payment gateway return URL |

### Payment callback

**Request (query parameters from Zarinpal):**

```
GET /payment/callback?Authority=<authority>&Status=OK
```

**Success response:** Redirect to `/` with flash `success`.

**Failure response:** Redirect to `/` with flash `error`.

---

## 💻 Development

### Composer scripts

| Script | Command | Description |
|--------|---------|-------------|
| `setup` | `composer setup` | Full project bootstrap |
| `dev` | `composer dev` | Concurrent dev servers |
| `test` | `composer test` | Clear config + run tests |

### NPM scripts

| Script | Command |
|--------|---------|
| `dev` | `vite` (HMR) |
| `build` | `vite build` (production) |

### Useful Artisan commands

```bash
php artisan serve                    # Development server
php artisan queue:listen             # Process queue jobs
php artisan schedule:work            # Run scheduler locally
php artisan appointments:remind      # Send 24h reminders manually
php artisan migrate:fresh            # Reset database
php artisan pail                     # Tail logs (dev)
php artisan filament:assets          # Publish admin panel CSS/JS/fonts (after composer install/update)
php artisan filament:optimize        # Cache Filament components
```

### Code style

Laravel Pint is included (`vendor/bin/pint`). No project-level `pint.json` — uses Laravel defaults (PSR-12).

---

## 🚀 Deployment

### Production checklist

- [ ] Set `APP_ENV=production`, `APP_DEBUG=false`
- [ ] Configure real database credentials
- [ ] Publish and run all vendor migrations (permission, media, activitylog, notifications)
- [ ] Configure mail, SMS, and payment gateway credentials
- [ ] Run `npm run build`
- [ ] Run optimization commands (`config:cache`, `route:cache`, `view:cache`)
- [ ] Set up queue worker (Supervisor/systemd)
- [ ] Set up cron for `schedule:run`
- [ ] Configure web server (Nginx/Apache) pointing to `public/`
- [ ] Set `storage/` and `bootstrap/cache/` permissions

---

## 🔒 Security

| Concern | Implementation |
|---------|----------------|
| **Authentication** | Laravel session guard, bcrypt passwords |
| **Authorization** | Role enum + `AppointmentPolicy` |
| **CSRF** | Enabled on web routes and Filament |
| **Mass assignment** | `$fillable` defined on all models |
| **Validation** | Custom rules for overlap and cancel window |
| **XSS** | Blade escaping; Filament sanitization |
| **SQL injection** | Eloquent ORM / query builder |
| **File upload** | MIME type restriction in `MedicalDocument` |
| **Rate limiting** | Laravel default (not custom-configured) |
| **Panel access** | `canAccessPanel()` blocks patients and inactive users |

### Recommendations

- Publish and configure Filament Shield for granular permissions
- Add rate limiting on payment callback and public forms
- Move SMS/payment secrets to `.env` (Kavenegar keys are referenced but not in `.env.example`)

---

## ⚡ Performance

| Technique | Usage |
|-----------|-------|
| **Database indexes** | Appointments (doctor+date+status), waiting list (doctor+date+priority) |
| **Eager loading** | `with()` in Livewire and Filament queries |
| **Cached settings** | `ClinicSetting::get()` uses forever cache |
| **Cached ratings** | `average_rating` / `reviews_count` on doctor profiles |
| **Queue** | Notifications use `Queueable` — run queue worker in production |
| **Asset bundling** | Vite production build |

---

## 🧪 Testing

### Framework

- **Pest PHP** v3 with Laravel plugin
- **PHPUnit** v11
- In-memory SQLite for tests (`phpunit.xml`)

### Test suites

| File | Coverage |
|------|----------|
| `tests/Unit/SlotServiceTest.php` | Slot generation, overlap exclusion, holiday override |
| `tests/Feature/NoOverlappingAppointmentTest.php` | Validation rule |
| `tests/Feature/MinTimeBeforeCancelTest.php` | 24-hour cancel window |
| `tests/Feature/AppointmentPolicyTest.php` | Role-based authorization |
| `tests/Unit/ExampleTest.php` | Placeholder |
| `tests/Feature/ExampleTest.php` | Placeholder |

### Run tests

```bash
composer test
# or
php artisan test
# or
./vendor/bin/pest
```

### Coverage

No coverage reporting is configured. Suggested additions:

- Payment gateway service tests (mocked)
- Observer/notification tests
- Filament resource feature tests
- RecurringService integration tests

---

## 📏 Coding Standards

| Standard | Applied |
|----------|---------|
| PSR-4 autoloading | `App\` → `app/` |
| PSR-12 style | Via Laravel Pint |
| Laravel conventions | Models, migrations, policies, observers |
| PHP 8.2+ features | Backed enums, constructor promotion, typed properties |
| Naming | English code identifiers; Persian UI labels in enums |
| Folder organization | Filament v5 nested resource structure |

---

## 📚 Dependencies

| Package | Purpose | Version | Used In |
|---------|---------|---------|---------|
| laravel/framework | Application framework | v12.64.0 | Core |
| filament/filament | Admin panel | v5.7.1 | Admin UI |
| livewire/livewire | Reactive components | v4.3.3 | Public site |
| spatie/laravel-permission | RBAC | v7.4.2 | User model (trait only) |
| bezhansalleh/filament-shield | Filament permissions | v4.2.0 | Not configured |
| spatie/laravel-activitylog | Audit log | v5.0.0 | Appointment model |
| spatie/laravel-medialibrary | File attachments | v11.23.2 | MedicalDocument |
| shetabit/payment | Payment abstraction | v6.4.0 | PaymentGatewayService |
| shetabit/multipay | Gateway drivers | v2.10.1 | Zarinpal integration |
| morilog/jalali | Jalali calendar | v3.5.0 | Dates across app |
| maatwebsite/excel | Excel import/export | v3.1.69 | Not used in app code |
| pestphp/pest | Testing | v3.8.7 | tests/ |
| laravel/pint | Code formatter | v1.29.3 | Dev tooling |
| laravel/sail | Docker dev environment | ^1.41 | Dev only |

---

## 🔑 Environment Variables

| Variable | Description | Required | Default |
|----------|-------------|----------|---------|
| `APP_NAME` | Application name | No | `Laravel` |
| `APP_ENV` | Environment | Yes | `local` |
| `APP_KEY` | Encryption key | Yes | — |
| `APP_DEBUG` | Debug mode | Yes | `true` |
| `APP_URL` | Base URL | Yes | `http://localhost` |
| `APP_LOCALE` | Locale | No | `en` |
| `DB_CONNECTION` | Database driver | Yes | `sqlite` |
| `DB_HOST` | Database host | MySQL/PG only | `127.0.0.1` |
| `DB_PORT` | Database port | MySQL/PG only | `3306` |
| `DB_DATABASE` | Database name | MySQL/PG only | `laravel` |
| `DB_USERNAME` | Database user | MySQL/PG only | `root` |
| `DB_PASSWORD` | Database password | MySQL/PG only | — |
| `SESSION_DRIVER` | Session storage | No | `database` |
| `QUEUE_CONNECTION` | Queue driver | No | `database` |
| `CACHE_STORE` | Cache driver | No | `database` |
| `FILESYSTEM_DISK` | Default storage disk | No | `local` |
| `MAIL_*` | Mail configuration | No | `log` mailer |
| `AWS_*` | S3 storage | No | — |
| `REDIS_*` | Redis connection | No | localhost defaults |
| `VITE_APP_NAME` | Frontend app name | No | `${APP_NAME}` |
| `KAVENEGAR_API_KEY` | SMS API key | For SMS | **Not in .env.example** |
| `KAVENEGAR_SENDER` | SMS sender number | For SMS | **Not in .env.example** |
| `ZARINPAL_MERCHANT_ID` | Payment gateway | For online pay | **Not in .env.example** (after publish) |

---

## 📸 Screenshots

<!-- Replace placeholder paths with actual screenshots -->

| Page | Preview |
|------|---------|
| Home | `![Home](docs/screenshots/home.png)` |
| Doctor List | `![Doctors](docs/screenshots/doctors.png)` |
| Doctor Profile | `![Doctor Profile](docs/screenshots/doctor-show.png)` |
| Waiting Room | `![Waiting Room](docs/screenshots/waiting-room.png)` |
| Admin Dashboard | `![Dashboard](docs/screenshots/admin-dashboard.png)` |
| Appointments | `![Appointments](docs/screenshots/admin-appointments.png)` |
| Triage Widget | `![Triage](docs/screenshots/admin-triage.png)` |

> Screenshot directory (`docs/screenshots/`) does not exist yet in the repository.

---

## 🗺 Roadmap

Based on current codebase gaps and installed-but-unused packages:

- [ ] Complete public online booking flow (slot buttons are display-only)
- [ ] Patient authentication and self-service portal
- [ ] Publish & configure Spatie Permission + Filament Shield
- [ ] Filament resources for Specialties, Waiting List, Recurring Patterns, Reviews, Clinic Settings
- [ ] Publish payment, media, activitylog, and notifications migrations
- [ ] Implement `maatwebsite/excel` exports (appointments, payments)
- [ ] Expand seeders with realistic demo data (doctors, specialties, schedules)
- [ ] Add `mobile` to `UserFactory` and fix `DatabaseSeeder`
- [ ] Document and add Kavenegar/payment vars to `.env.example`
- [ ] REST or Livewire API for mobile app integration
- [ ] Redis cache/queue for production scaling
- [ ] Docker/Sail compose file for team onboarding
- [ ] Persian locale files (`APP_LOCALE=fa`)
- [ ] Test coverage for payments, observers, and Filament actions

---

## ⚠️ Known Issues

| Issue | Severity | Details |
|-------|----------|---------|
| ~~**UserFactory missing `mobile`**~~ | ~~High~~ | ✅ **Fixed** — `DatabaseSeeder` now creates users with mobile directly |
| ~~**Vendor migrations not published**~~ | ~~High~~ | ✅ **Fixed** — see [Quick Start](#-quick-start-fully-working-demo) section |
| **Filament Shield not configured** | Medium | Package installed but not registered in panel provider |
| **Spatie Permission unused** | Medium | `HasRoles` trait present; no permissions seeded or enforced |
| **maatwebsite/excel unused** | Low | Declared in composer.json but no application code |
| **Public booking incomplete** | Medium | Doctor show page displays slots but buttons have no booking action |
| **SMS config missing** | Medium | `SmsChannel` reads `config('services.kavenegar.*')` but keys not in config/env |
| **Payment config not published** | Medium | Uses vendor default; no project `config/payment.php` |
| **WaitingListObserver empty** | Low | `created()` handler is a stub |
| **No Specialty admin UI** | Low | Specialties only manageable via database/tinker |
| **RecurringService no UI** | Low | Service exists; no Filament resource or command |
| **APP_LOCALE=en** | Low | UI is Persian but Laravel locale is English |
| **No package-lock.json** | Low | npm lockfile not committed |

> ℹ️ **Compatibility note:** The `spatie/laravel-activitylog` v5.0 package moved its `LogsActivity` trait from `Spatie\Activitylog\Traits\` to `Spatie\Activitylog\Models\Concerns\` (and `LogOptions` from `Spatie\Activitylog\` to `Spatie\Activitylog\Support\`). The `Appointment` model has been updated to use the new namespaces.

---

## 🤝 Contributing

Contributions are welcome. Please follow these guidelines:

1. **Fork** the repository and create a feature branch from `main`
2. **Follow** existing code conventions (PSR-12, Laravel patterns, Persian UI labels in enums)
3. **Write tests** for new business logic (Pest preferred)
4. **Run** `./vendor/bin/pint` before committing
5. **Run** `composer test` and ensure all tests pass
6. **Open a Pull Request** with a clear description of changes

### Branch naming

- `feature/appointment-export`
- `fix/user-factory-mobile`
- `docs/readme-update`

---

## 📄 License

This project is open-sourced software licensed under the **[MIT License](https://opensource.org/licenses/MIT)**, as specified in `composer.json`.

---

## 🙏 Credits

| Project | Role |
|---------|------|
| [Laravel](https://laravel.com/) | Application framework |
| [Filament](https://filamentphp.com/) | Admin panel |
| [Livewire](https://livewire.laravel.com/) | Frontend interactivity |
| [Spatie](https://spatie.be/) | Permission, Activity Log, Media Library |
| [Shetabit Payment](https://github.com/shetabit/payment) | Iranian payment gateways |
| [Morilog Jalali](https://github.com/morilog/jalali) | Jalali calendar |
| [Bezhan Salleh Filament Shield](https://github.com/bezhanSalleh/filament-shield) | Permission management |
| [Maatwebsite Excel](https://laravel-excel.com/) | Excel handling (installed) |
| [Pest PHP](https://pestphp.com/) | Testing framework |

---

## 📎 Appendix

<details>
<summary><strong>Useful Artisan commands</strong></summary>

```bash
php artisan about                      # Application info
php artisan migrate:status             # Migration status
php artisan db:show                    # Database overview
php artisan route:list                 # All routes
php artisan appointments:remind        # Manual reminder dispatch
php artisan schedule:list              # Scheduled tasks
php artisan queue:failed               # Failed jobs
php artisan storage:link               # Public storage symlink
php artisan optimize:clear             # Clear all caches
php artisan filament:cache-components    # Cache Filament
php artisan shield:generate --all      # Generate permissions (after Shield setup)
```

</details>

<details>
<summary><strong>Useful Composer commands</strong></summary>

```bash
composer install                       # Install dependencies
composer update                        # Update dependencies
composer dump-autoload                 # Regenerate autoloader
composer setup                         # Full project setup
composer dev                           # Start dev environment
composer test                          # Run test suite
./vendor/bin/pint                      # Format PHP code
./vendor/bin/pest                      # Run Pest directly
```

</details>

<details>
<summary><strong>Useful NPM commands</strong></summary>

```bash
npm install                            # Install frontend deps
npm run dev                            # Vite dev server with HMR
npm run build                          # Production asset build
```

</details>

<details>
<summary><strong>Useful Git commands</strong></summary>

```bash
git clone <repository-url> clinic
git checkout -b feature/my-feature
git add .
git commit -m "Describe your change"
git push origin feature/my-feature
```

</details>

<details>
<summary><strong>Troubleshooting</strong></summary>

### Migration fails on `users.mobile`

The domain migration adds a required unique `mobile` column. Ensure existing users have mobile numbers or run migrations on a fresh database.

### `SQLSTATE: no such table: notifications`

Run:

```bash
php artisan notifications:table
php artisan migrate
```

### Filament login works but no data

Seed specialties, doctors, and schedules manually — the default seeder only creates one test user.

### SMS not sending

1. Add Kavenegar credentials to `.env`
2. Add `kavenegar` array to `config/services.php`
3. Ensure queue worker is running (notifications may be queued)

### Payment callback returns error

1. Publish payment config: `php artisan vendor:publish --provider="Shetabit\Payment\PaymentServiceProvider"`
2. Set merchant ID in `.env`
3. Verify callback URL is registered with your gateway

### Vite assets not loading

```bash
npm install
npm run build
php artisan optimize:clear
```

### Permission denied on storage (Linux)

```bash
sudo chown -R $USER:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

</details>

---

<p align="center">
  Built with ❤️ using Laravel, Filament, and Livewire<br>
  <strong>کلینیک سلامت</strong> — Smart Clinic Management
</p>
