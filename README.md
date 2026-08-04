<div align="center">

# 🏥 Clinic Management System

### سیستم مدیریت کلینیک

**یک سامانه‌ی مدرن مدیریت کلینیک با پنج پنل اختصاصی برای مدیر، منشی، پرستار، پزشک و بیمار — ساخته‌شده با Laravel 12 و FilamentPHP 5**

*A modern, role-based medical clinic management system built with Laravel 12, FilamentPHP 5 and Livewire 4 — with first-class Persian (Jalali) calendar and RTL support.*

<br>

[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com/)
[![Filament](https://img.shields.io/badge/Filament-5-F59E0B?style=flat-square&logo=laravel&logoColor=white)](https://filamentphp.com/)
[![Livewire](https://img.shields.io/badge/Livewire-4-FB70A9?style=flat-square&logo=livewire&logoColor=white)](https://livewire.laravel.com/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind-4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)](https://tailwindcss.com/)
[![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Tests](https://img.shields.io/badge/Pest-32%20passed-22C55E?style=flat-square&logo=pestphp&logoColor=white)](#-development-standards--testing)
[![License](https://img.shields.io/badge/License-MIT-3DA639?style=flat-square&logo=opensourceinitiative&logoColor=white)](#-license--مجوز)

<br>

[**🇮🇷 فارسی**](#-فارسی) &nbsp;•&nbsp; [**🇬🇧 English**](#-english) &nbsp;•&nbsp; [**🧱 Architecture**](#-architecture--معماری) &nbsp;•&nbsp; [**⚙️ Installation**](#️-installation--نصب-و-راه‌اندازی) &nbsp;•&nbsp; [**📸 Screenshots**](#-screenshots--تصاویر) &nbsp;•&nbsp; [**🗺️ Roadmap**](#️-roadmap--نقشه-راه)

</div>

---

## 📑 Table of Contents

| # | فارسی | English |
|:--:|---|---|
| 1 | [معرفی پروژه](#-فارسی) | [Project Overview](#-english) |
| 2 | [امکانات اصلی](#امکانات-اصلی) | [Features](#features) |
| 3 | [داشبوردهای اختصاصی](#داشبوردهای-اختصاصی) | [Role Dashboards](#role-dashboards) |
| 4 | [معماری](#-architecture--معماری) | [Architecture](#-architecture--معماری) |
| 5 | [امنیت و کنترل دسترسی](#-security--امنیت-و-کنترل-دسترسی) | [Security](#-security--امنیت-و-کنترل-دسترسی) |
| 6 | [طراحی پایگاه داده](#-database-design--طراحی-پایگاه-داده) | [Database Design](#-database-design--طراحی-پایگاه-داده) |
| 7 | [نصب و راه‌اندازی](#️-installation--نصب-و-راه‌اندازی) | [Installation](#️-installation--نصب-و-راه‌اندازی) |
| 8 | [تنظیمات محیط](#-environment-configuration--تنظیمات-محیط) | [Configuration](#-environment-configuration--تنظیمات-محیط) |
| 9 | [حساب‌های نمونه](#-demo-accounts--حساب‌های-نمونه) | [Demo Accounts](#-demo-accounts--حساب‌های-نمونه) |
| 10 | [تصاویر](#-screenshots--تصاویر) | [Screenshots](#-screenshots--تصاویر) |
| 11 | [نقشه راه](#️-roadmap--نقشه-راه) | [Roadmap](#️-roadmap--نقشه-راه) |
| 12 | [استانداردها و تست](#-development-standards--testing) | [Standards & Testing](#-development-standards--testing) |
| 13 | [مشارکت](#-contributing--راهنمای-مشارکت) | [Contributing](#-contributing--راهنمای-مشارکت) |
| 14 | [مجوز](#-license--مجوز) | [License](#-license--مجوز) |

---

## 🇮🇷 فارسی

<div dir="rtl" align="right">

### معرفی پروژه

**سیستم مدیریت کلینیک** یک نرم‌افزار جامع مدیریت مطب و کلینیک است که تمام چرخه‌ی کاری یک مرکز درمانی — از ثبت بیمار و نوبت‌دهی تا ثبت علائم حیاتی، صدور نسخه و ثبت پرداخت — را در یک سامانه‌ی یکپارچه پوشش می‌دهد.

برخلاف پنل‌های ادمین معمول، این پروژه به‌جای یک داشبورد مشترک، **پنج پنل مستقل Filament** دارد؛ هر نقش تنها ابزار و داده‌های مربوط به خودش را می‌بیند و جداسازی داده در سطح ردیف (row-level) هم در کوئری‌ها و هم در Policy‌ها اعمال می‌شود.

| بخش | توضیح |
|---|---|
| 🩺 **مدیریت پزشکان** | پروفایل پزشک شامل تخصص، شماره پروانه، تعرفه ویزیت، بیوگرافی و وضعیت فعال/غیرفعال + برنامه‌ی هفتگی و استثناهای تاریخ |
| 👥 **مدیریت بیماران** | ثبت بیمار همراه با ساخت حساب کاربری، تاریخ تولد شمسی، گروه خونی، نوع بیمه و سابقه‌ی پزشکی |
| 📅 **سیستم نوبت‌دهی** | تولید خودکار اسلات‌های آزاد از برنامه‌ی پزشک، جلوگیری از تداخل، لغو و جابه‌جایی با قواعد مشخص |
| 📁 **پرونده پزشکی** | اسناد پزشکی با آپلود فایل روی دیسک خصوصی، علائم حیاتی، یادداشت محرمانه‌ی پزشک |
| 💊 **نسخه‌ها** | صدور نسخه توسط پزشک و مشاهده/دانلود آن توسط بیمار در پرتال |
| 💳 **پرداخت‌ها** | ثبت پرداخت نقدی/کارتی روی هر نوبت، محاسبه‌ی مبلغ قابل پرداخت با احتساب تخفیف |
| 📊 **داشبوردهای اختصاصی** | ویجت‌های آماری، صف تریاژ، درآمد هفتگی و لیست‌های عملیاتی برای هر نقش |
| 🌐 **وب‌سایت عمومی** | صفحه‌ی اصلی، لیست و پروفایل پزشکان، اتاق انتظار زنده، تماس با ما و سؤالات متداول |

</div>

### امکانات اصلی

<div dir="rtl" align="right">

#### 👤 مدیریت کاربران و نقش‌ها

پنج نقش با مجوزهای مجزا؛ نقش روی ستون `users.role` نگهداری می‌شود و به‌صورت خودکار با نقش‌های Spatie Permission همگام‌سازی می‌شود (`UserObserver`).

| نقش | کلید | دسترسی پنل | خلاصه‌ی مجوزها |
|---|---|---|---|
| **مدیر کلینیک** | `admin` | `/admin` + همه‌ی پنل‌های کارمندی | همه‌ی ۱۴ مجوز سیستم |
| **منشی** | `secretary` | `/secretary` | مشاهده/ایجاد/ویرایش نوبت‌ها و بیماران |
| **پرستار** | `nurse` | `/nurse` | ثبت علائم حیاتی، پرونده پزشکی، مشاهده‌ی نوبت‌ها |
| **پزشک** | `doctor` | `/doctor` | نوبت‌ها و بیماران خودش، پرونده و نسخه، گزارش‌ها |
| **بیمار** | `patient` | `/patient` | نوبت‌های خودش، پرونده و نسخه‌های خودش |

> ثبت‌نام آزاد در پرتال بیمار **غیرفعال** است؛ حساب بیماران توسط منشی یا مدیر ساخته می‌شود. کاربر غیرفعال (`is_active = false`) به هیچ پنلی راه ندارد.

#### 📅 سیستم نوبت‌دهی هوشمند

- **برنامه‌ی هفتگی پزشک** (`schedules`): برای هر روز هفته می‌توان چند شیفت (مثلاً صبح و عصر) با مدت اسلات دلخواه تعریف کرد.
- **استثنای تاریخ** (`schedule_overrides`): یک تاریخ مشخص را تعطیل کنید یا برای آن شیفت اضافه با ساعت و مدت اسلات متفاوت تعریف کنید (استثنا جایگزین برنامه‌ی هفتگی می‌شود).
- **اسلات‌های آزاد**: سرویس `SlotService` اسلات‌ها را از برنامه می‌سازد و اسلات‌های رزروشده (وضعیت `pending` یا `confirmed`) و اسلات‌های گذشته‌ی امروز را حذف می‌کند؛ اسلات ناقص در انتهای شیفت هرگز ساخته نمی‌شود.
- **تقویم شمسی**: فرم‌ها با کامپوننت `JalaliDatePicker` کار می‌کنند؛ نمایش شمسی است اما مقدار ذخیره‌شده در دیتابیس میلادی می‌ماند.
- **وضعیت نوبت**: در انتظار → تأیید شده → انجام شده / لغو شده (Enum با برچسب و رنگ فارسی).
- **لغو و جابه‌جایی**: اکشن اختصاصی برای تکمیل ویزیت، لغو (با ثبت دلیل) و جابه‌جایی؛ بیمار تنها تا ۲۴ ساعت پیش از نوبت اجازه‌ی لغو دارد.
- **جلوگیری از تداخل**: علاوه بر اسلات‌های محاسبه‌شده، قاعده‌ی `NoOverlappingAppointment` در سمت سرور هم بازه‌ی زمانی را دوباره بررسی می‌کند.
- **نوبت مهمان**: امکان ثبت نوبت با نام و موبایل بیمار بدون حساب کاربری.

#### 📁 پرونده پزشکی

- **اسناد پزشکی** در پنج نوع: آزمایش، تصویربرداری، نامه، نسخه و سایر؛ فایل‌ها با Spatie Media Library روی دیسک خصوصی ذخیره می‌شوند (فقط `pdf`، `jpeg`، `png`، `dicom` تا ۱۰ مگابایت).
- **علائم حیاتی**: فشار خون، دما، وزن و قند خون با اعتبارسنجی محدوده؛ برای هر نوبت می‌توان چند نوبت اندازه‌گیری ثبت کرد و ثبت‌کننده ذخیره می‌شود.
- **سابقه‌ی بیمار**: تاریخچه‌ی ویزیت‌های انجام‌شده، اسناد و نسخه‌ها به‌صورت polymorphic به بیمار یا نوبت متصل می‌شوند.
- **یادداشت پزشکی محرمانه**: فیلد `medical_notes` تنها در فرم پزشک قابل ویرایش است و از یادداشت عمومی نوبت جدا نگه داشته شده.
- **لاگ فعالیت**: تغییرات نوبت‌ها با Spatie Activity Log ثبت و در تایم‌لاین پنل مدیر نمایش داده می‌شود.

</div>

### داشبوردهای اختصاصی

<div dir="rtl" align="right">

| پنل | مسیر | ابزارها |
|---|---|---|
| 🛡️ **مدیر** | `/admin` | مدیریت کامل کاربران، پزشکان، بیماران و نوبت‌ها + برنامه‌ی هفتگی و استثناها + پرداخت‌ها و علائم حیاتی و اسناد هر نوبت + تأیید نظرات + تایم‌لاین فعالیت. ویجت‌ها: آمار امروز، نمودار درآمد ۷ روز گذشته، صف تریاژ |
| 📋 **منشی** | `/secretary` | ثبت و ویرایش نوبت (بدون حذف)، ثبت بیمار همراه با ساخت حساب، مشاهده‌ی برنامه‌ی پزشکان (فقط‌خواندنی). ویجت‌ها: نوبت‌های امروز، نوبت‌های در انتظار تأیید، ظرفیت آزاد پزشکان، بیماران تازه ثبت‌شده |
| 🩺 **پرستار** | `/nurse` | ثبت علائم حیاتی، تکمیل اطلاعات پزشکی بیمار، پرونده‌های پزشکی، مشاهده‌ی نوبت‌ها (فقط‌خواندنی). ویجت‌ها: بیماران امروز، صف انتظار تریاژ، آخرین علائم حیاتی، آخرین پرونده‌ها |
| 👨‍⚕️ **پزشک** | `/doctor` | فقط نوبت‌ها و بیماران خودش؛ ثبت یادداشت پزشکی، تکمیل یا لغو ویزیت، پرونده‌ی پزشکی و صدور نسخه. ویجت‌ها: آمار بیماران، نوبت‌های امروز، نوبت‌های آینده، سابقه‌ی ویزیت‌ها |
| 👤 **بیمار** | `/patient` | رزرو نوبت با انتخاب پزشک/تاریخ/اسلات، لغو نوبت در بازه‌ی مجاز، مشاهده و دانلود اسناد و نسخه‌های خودش، ویرایش پروفایل و بازیابی رمز. ویجت‌ها: نوبت‌های آینده، پزشکان من، نسخه‌ها، پرونده‌ها |

</div>

---

## 🇬🇧 English

### Project Overview

**Clinic Management System** is a full-stack clinic operations platform that covers the complete
patient journey: registration, appointment booking, triage and vital signs, medical documents,
prescriptions, and payment recording.

Instead of a single shared admin area, the application ships **five independent Filament panels** —
one per role. Each panel discovers only its own resources, scopes every query to the signed-in
user's own data, and re-checks that ownership in Laravel policies, so authorization is enforced at
two layers rather than hidden in the UI.

| Domain | What it does |
|---|---|
| 🩺 **Doctors** | Profiles with specialty, license number, visit fee, bio, rating, plus weekly schedules and per-date overrides |
| 👥 **Patients** | Patient profiles (Jalali birth date, blood group, insurance, medical history) created together with a user account |
| 📅 **Appointments** | Slot generation from doctor schedules, overlap prevention, status workflow, cancel/reschedule actions |
| 📁 **Medical records** | Typed documents with private file storage, repeatable vital signs, doctor-only medical notes |
| 💊 **Prescriptions** | Issued by doctors, downloadable by the patient in their portal |
| 💳 **Payments** | Cash/card payments recorded per appointment, payable amount = visit fee − discount |
| 📊 **Dashboards** | Stats, weekly income chart, triage queue, and operational tables per role |
| 🌐 **Public site** | Home, doctor directory and profile, live waiting room board, contact, FAQ |

### Features

<table>
<tr><td width="50%" valign="top">

**Users & roles**
- 5 roles: `admin`, `secretary`, `nurse`, `doctor`, `patient`
- 14 granular permissions (Spatie Permission)
- `users.role` column mirrored into Spatie roles automatically
- Self-registration disabled — staff create patient accounts
- Deactivated users are locked out of every panel

**Smart scheduling**
- Weekly schedules with multiple shifts per weekday
- Per-date overrides: day off, or an extra shift with its own hours and slot length
- Free-slot computation excludes booked (`pending`/`confirmed`) and past slots
- Jalali (Persian) date picker; values stay Gregorian in the database
- Cancel/reschedule actions with a 24-hour patient cut-off
- Server-side `NoOverlappingAppointment` validation rule
- Guest appointments (name + mobile, no account)

</td><td width="50%" valign="top">

**Medical records**
- Document types: lab, imaging, letter, prescription, other
- Private-disk uploads via Spatie Media Library (`pdf`, `jpeg`, `png`, `dicom`, ≤ 10 MB)
- Multiple vital-sign readings per appointment with validated ranges
- Confidential `medical_notes` editable only by the treating doctor
- Appointment changes tracked with Spatie Activity Log and shown in an admin timeline

**Clinic operations**
- Reviews with admin approval and automatic doctor rating recalculation
- Waiting list: when an appointment is cancelled, the highest-priority patient for that doctor/date is notified automatically
- Notifications: database, mail, and an SMS channel (Kavenegar)
- `appointments:remind` command scheduled daily at 10:00 for next-day reminders
- Live public waiting-room board (15s polling) with delay estimates and "track my turn" by mobile number

</td></tr>
</table>

### Role Dashboards

| Panel | Path | Scope |
|---|---|---|
| 🛡️ **Admin** | `/admin` | Full CRUD on users, doctors, patients, appointments; schedules & overrides; payments, vitals and documents per appointment; review approval; activity timeline |
| 📋 **Secretary** | `/secretary` | Create/edit appointments (no delete), register patients with their user account, read-only doctor schedules |
| 🩺 **Nurse** | `/nurse` | Record vital signs, update patient medical data, manage medical records, read-only appointments |
| 👨‍⚕️ **Doctor** | `/doctor` | Own appointments and own patients only; medical notes, complete/cancel visits, records and prescriptions |
| 👤 **Patient** | `/patient` | Book and cancel own appointments, view/download own records and prescriptions, edit profile, reset password |

---

## 🧱 Architecture — معماری

Standard **Laravel MVC** with a Filament-driven presentation layer, thin controllers, and business
rules pushed down into services, policies, observers and validation rules.

### Filament multi-panel layout

Each panel is a `PanelProvider` that shares one base configuration (`app/Filament/Concerns/ClinicPanel.php`)
and then auto-discovers **only its own** directory — a resource cannot leak from one panel to another.

```
Panel providers (bootstrap/providers.php)
├── AdminPanelProvider      → /admin      (default panel + activity timeline plugin)
├── SecretaryPanelProvider  → /secretary  (پنل منشی)
├── NursePanelProvider      → /nurse      (پنل پرستار)
├── DoctorPanelProvider     → /doctor     (پنل پزشک)
└── PatientPanelProvider    → /patient    (پرتال بیمار — password reset + profile)
```

Shared panel setup: per-panel login, brand colors, `Vazirmatn` font, one Vite theme, session/CSRF
middleware stack, and a render hook that injects the Jalali date-picker script.

### Application layers

```
app/
├── Enums/            Role, Permission, AppointmentStatus, PaymentMethod/Status,
│                     TransactionStatus, DocumentType, Frequency  (Persian labels + colors)
├── Models/           15 Eloquent models (User, DoctorProfile, PatientProfile, Appointment,
│                     Schedule, ScheduleOverride, MedicalDocument, VitalSign, Payment,
│                     Transaction, Review, Specialty, WaitingList, RecurringPattern,
│                     ClinicSetting)
├── Policies/         Row-level authorization per model (+ Concerns/ChecksPermissions)
├── Services/         SlotService, RecurringService, WaitingListService, PaymentGatewayService
├── Observers/        AppointmentObserver, ReviewObserver, UserObserver
├── Rules/            NoOverlappingAppointment, MinTimeBeforeCancel
├── Notifications/    Booked, Cancelled, Reminder, ReviewRequest, TriageRequest,
│                     WaitingListSlotOpened  (+ Channels/SmsChannel)
├── Support/          Jalali helper, Slot value object
├── Livewire/         Public site: Home, DoctorList, DoctorShow, WaitingRoom, Contact, Faq
├── Console/Commands/ appointments:remind
└── Filament/
    ├── Concerns/     ClinicPanel, AppointmentSchema, AppointmentTable,
    │                 MedicalDocumentSchema, ScopesToDoctor, ScopesToPatient,
    │                 ScopesDocumentsToPatient
    ├── Forms/        JalaliDatePicker (custom Filament field)
    ├── Admin/        Resources · Pages · Widgets · RelationManagers
    ├── Secretary/    Resources · Pages · Widgets
    ├── Nurse/        Resources · Pages · Widgets
    ├── Doctor/       Resources · Pages · Widgets
    └── Patient/      Resources · Pages · Widgets
```

| Building block | Role in this project |
|---|---|
| **Resources** | One per model per panel; forms/tables are composed from shared `Concerns` traits so the same appointment form logic is reused across panels without duplication |
| **Pages** | Per-panel `Dashboard` pages, plus single-page `Manage*` resources where full CRUD pages are unnecessary |
| **Widgets** | Stats overviews, a weekly income chart, and table widgets with inline modal actions (record vitals, confirm appointment, save note, cancel, download) |
| **Relation managers** | Payments, vital signs and documents under an appointment; schedules, overrides, appointments and reviews under a doctor |
| **Policies** | Registered explicitly in `AppServiceProvider`; every ability combines a permission check with an ownership check |
| **Services** | Slot generation, recurring series, waiting-list notification, and payment gateway integration kept out of the UI layer |

### Public routes (Livewire + Tailwind)

| Route | Page |
|---|---|
| `/` | Home: search, top-rated doctors, specialties, FAQ preview |
| `/doctors` | Doctor directory with search, specialty and "available today" filters (URL-bound, paginated) |
| `/doctors/{doctorProfile}` | Doctor profile, approved reviews, Jalali calendar + free slots |
| `/waiting-room` | Live queue board per doctor, delay and wait estimates, track-by-mobile lookup |
| `/contact`, `/faq` | Contact form and FAQ |
| `/payment/callback` | Payment gateway return endpoint (verify + redirect) |

---

## 🔐 Security — امنیت و کنترل دسترسی

Authorization is enforced in **three independent layers**, so a bug in one does not open the data.

```
1. Panel access      User::canAccessPanel()  →  which role may open which panel
2. Query scoping     ScopesToDoctor / ScopesToPatient / ScopesDocumentsToPatient
                     →  getEloquentQuery() never returns foreign rows
3. Policies          permission check (Spatie) + ownership check per record
```

### Role-Based Access Control

Roles and permissions are seeded from enums (`app/Enums/Role.php`, `app/Enums/Permission.php`) by
`RolePermissionSeeder`, and `UserObserver` keeps the `users.role` column and the Spatie role in sync.

| Permission | admin | secretary | nurse | doctor | patient |
|---|:--:|:--:|:--:|:--:|:--:|
| `appointments.view` | ✅ | ✅ | ✅ | ✅ | ✅ |
| `appointments.create` | ✅ | ✅ | — | — | ✅ |
| `appointments.update` | ✅ | ✅ | — | ✅ | — |
| `appointments.delete` | ✅ | — | — | — | — |
| `patients.view` | ✅ | ✅ | ✅ | ✅ | — |
| `patients.create` | ✅ | ✅ | — | — | — |
| `patients.update` | ✅ | ✅ | ✅ | — | — |
| `medical_records.view` | ✅ | — | ✅ | ✅ | ✅ |
| `medical_records.create` | ✅ | — | ✅ | ✅ | — |
| `medical_records.update` | ✅ | — | ✅ | ✅ | — |
| `vital_signs.manage` | ✅ | — | ✅ | ✅ | — |
| `reports.view` | ✅ | — | — | ✅ | — |
| `users.manage` | ✅ | — | — | — | — |
| `settings.manage` | ✅ | — | — | — | — |

### Data isolation — جداسازی داده

<div dir="rtl" align="right">

- **پزشک** تنها نوبت‌هایی را می‌بیند که `doctor_profile_id` آن‌ها برابر پروفایل خودش باشد و تنها بیمارانی را می‌بیند که حداقل یک نوبت با او داشته‌اند.
- **بیمار** تنها نوبت‌ها، اسناد و نسخه‌های متعلق به پروفایل خودش را می‌بیند؛ در فرم رزرو، `patient_profile_id` و وضعیت نوبت از سمت سرور تعیین می‌شود و از فرم قابل تغییر نیست.
- **پرستار و منشی** به داده‌های عملیاتی کلینیک دسترسی دارند اما اجازه‌ی حذف نوبت را ندارند؛ حذف نوبت تنها مجوز مدیر است (و در جریان کاری با «لغو» جایگزین شده تا سابقه از بین نرود).
- کاربری که پروفایل مربوطه را نداشته باشد، کوئری‌اش به `1 = 0` محدود می‌شود؛ یعنی خطای دسترسی «باز» رخ نمی‌دهد و پیش‌فرض، بستن دسترسی است.
- سطح دسترسی به اسناد از طریق رابطه‌ی polymorphic بررسی می‌شود؛ اگر مالک سند قابل تشخیص نباشد، دسترسی رد می‌شود.
- تغییر نقش کاربر تنها با مجوز `users.manage` و از طریق Gate اختصاصی `changeUserRole` امکان‌پذیر است و در سمت سرور نیز دوباره بررسی می‌شود.
- گزارش لاگ فعالیت فقط‌خواندنی است: تمام قابلیت‌های نوشتن/حذف در `ActivityPolicy` بسته شده‌اند.

</div>

Other hardening in place: hashed passwords, mobile format validation (`/^09\d{9}$/`), unique mobile /
national code / license number, private storage disk for medical files with a MIME allow-list, CSRF and
session middleware on every panel, and no self-deletion of the signed-in admin account.

> ⚠️ `/payment/callback` is intentionally public (gateway return URL). Payment integrity relies on the
> gateway's own `verify()` result, not on the query string.

---

## 🗄 Database Design — طراحی پایگاه داده

### Main entities

| Entity | Table | Key columns |
|---|---|---|
| **User** | `users` | `name`, `email` (unique), `mobile` (unique), `national_code` (unique), `role` (indexed), `is_active`, `avatar_path` |
| **Specialty** | `specialties` | `name` (unique), `slug` (unique, auto-generated), `icon`, `description` |
| **DoctorProfile** | `doctor_profiles` | `user_id`, `specialty_id`, `medical_license_number` (unique), `visit_fee`, `bio`, `average_rating`, `reviews_count`, `is_active` |
| **PatientProfile** | `patient_profiles` | `user_id` (nullable), `birth_date`, `blood_group`, `insurance_type`, `medical_history` |
| **Schedule** | `schedules` | `doctor_profile_id`, `day_of_week` (0 = شنبه … 6 = جمعه), `start_time`, `end_time`, `slot_duration`, `is_active` |
| **ScheduleOverride** | `schedule_overrides` | `doctor_profile_id`, `date`, `is_available`, optional `start_time`/`end_time`/`slot_duration`, `reason` — unique per doctor+date |
| **Appointment** | `appointments` | `doctor_profile_id`, `patient_profile_id` (nullable), `schedule_id`, `recurring_pattern_id`, `appointment_date`, `start_time`, `end_time`, `status`, `notes`, `medical_notes`, `guest_name`, `guest_mobile`, `discount_amount`, `cancellation_reason` |
| **MedicalDocument** | `medical_documents` | `documentable_type` + `documentable_id` (polymorphic), `uploaded_by`, `title`, `description`, `type` |
| **VitalSign** | `vital_signs` | `appointment_id`, `recorded_by`, `blood_pressure`, `temperature`, `weight`, `blood_sugar`, `notes` |
| **Payment** | `payments` | `appointment_id`, `recorded_by`, `amount`, `method`, `status`, `paid_at` |
| **Transaction** | `transactions` | `appointment_id`, `payment_id`, `amount`, `gateway`, `gateway_reference` (indexed), `status`, `paid_at`, `meta` |
| **Review** | `reviews` | `appointment_id` (unique), `doctor_profile_id`, `patient_profile_id`, `rating` 1–5, `comment`, `is_approved`, `approved_at` |
| **WaitingList** | `waiting_lists` | `patient_profile_id`, `doctor_profile_id`, `preferred_date`, `priority` (1 = highest), `notified_at` |
| **RecurringPattern** | `recurring_patterns` | `doctor_profile_id`, `patient_profile_id`, `frequency`, `interval`, `occurrences`, `start_date`, `end_date`, `is_active` |
| **ClinicSetting** | `clinic_settings` | `key` (unique), `value` — cached key/value store |

Package tables: `roles` / `permissions` / `model_has_*` (Spatie Permission), `activity_log`
(Spatie Activity Log), `media` (Spatie Media Library), `notifications`, plus Laravel's `cache`,
`jobs` and `sessions` tables.

### Relationships

```mermaid
erDiagram
    USER ||--o| DOCTOR_PROFILE : "has one"
    USER ||--o| PATIENT_PROFILE : "has one"
    SPECIALTY ||--o{ DOCTOR_PROFILE : "categorizes"
    DOCTOR_PROFILE ||--o{ SCHEDULE : "weekly hours"
    DOCTOR_PROFILE ||--o{ SCHEDULE_OVERRIDE : "date exceptions"
    DOCTOR_PROFILE ||--o{ APPOINTMENT : "provides"
    PATIENT_PROFILE ||--o{ APPOINTMENT : "books"
    SCHEDULE ||--o{ APPOINTMENT : "source slot"
    RECURRING_PATTERN ||--o{ APPOINTMENT : "generates"
    APPOINTMENT ||--o{ VITAL_SIGN : "readings"
    APPOINTMENT ||--o{ PAYMENT : "charges"
    APPOINTMENT ||--o{ TRANSACTION : "gateway attempts"
    PAYMENT ||--o| TRANSACTION : "settles"
    APPOINTMENT ||--o| REVIEW : "one review"
    DOCTOR_PROFILE ||--o{ REVIEW : "rated by"
    APPOINTMENT ||--o{ MEDICAL_DOCUMENT : "polymorphic"
    PATIENT_PROFILE ||--o{ MEDICAL_DOCUMENT : "polymorphic"
    DOCTOR_PROFILE ||--o{ WAITING_LIST : "queue for"
    PATIENT_PROFILE ||--o{ WAITING_LIST : "waits"
```

**Notes on the design**

- `MedicalDocument` is **polymorphic** (`documentable`): a document can belong to an `Appointment`
  (visit-specific, e.g. a prescription) or directly to a `PatientProfile` (general record). Prescriptions
  are simply documents with `type = prescription`, which is why the doctor and patient panels can expose
  them as a separate resource without a separate table.
- `patient_profiles.user_id` is nullable (`nullOnDelete`) and appointments keep `guest_name`/`guest_mobile`,
  so walk-in patients can be booked before an account exists.
- Deleting a doctor cascades to their schedules, overrides and appointments; deleting a patient nulls the
  appointment link instead of destroying clinic history.
- Composite indexes back the hot paths: `(doctor_profile_id, appointment_date, status)` for overlap
  detection, `(doctor_profile_id, day_of_week, is_active)` for slot generation, and
  `(doctor_profile_id, preferred_date, priority)` for the waiting list.

---

## ⚙️ Installation — نصب و راه‌اندازی

### Requirements

| Requirement | Version | Notes |
|---|---|---|
| **PHP** | `^8.2` | Verified on PHP 8.4. Extensions: `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `mbstring`, `openssl`, `pdo`, `pdo_mysql`, `tokenizer`, `xml`, `zip` |
| **Composer** | 2.x | — |
| **Node.js** | ≥ 20 | npm ≥ 10 (Vite 7 + Tailwind 4) |
| **MySQL** | 8.0+ | MariaDB 10.6+ also works; use `utf8mb4_unicode_ci` |
| **pdo_sqlite** | optional | Only needed to run the test suite (in-memory SQLite) |

### Quick install

```bash
# 1. Clone
git clone https://github.com/MojtabaJahrami/test-clinic.git clinic
cd clinic

# 2. PHP dependencies
composer install

# 3. Environment
cp .env.example .env
php artisan key:generate
#    → now edit .env and set the DB_* values (see Configuration below)

# 4. Create the database (MySQL)
mysql -u root -e "CREATE DATABASE clinic CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 5. Migrate + seed demo data
php artisan migrate --seed

# 6. Frontend assets
npm install
npm run build

# 7. Filament assets + storage symlink
php artisan filament:assets
php artisan storage:link

# 8. Serve
php artisan serve
```

Then open **http://localhost:8000** for the public site, or one of the panels:
`/admin` · `/secretary` · `/nurse` · `/doctor` · `/patient`.

### One-command setup

The repository ships Composer scripts for the whole flow:

```bash
composer setup   # install → .env → key → filament:assets → migrate → seed → npm build → storage:link
composer dev     # php artisan serve + queue:listen + pail + vite, all in one terminal
composer test    # config:clear + artisan test
```

> 💡 All package migrations (permissions, media, activity log, notifications) are already committed to
> `database/migrations`, so no `vendor:publish` step is required.

---

## 🔧 Environment Configuration — تنظیمات محیط

### Application & locale

```env
APP_NAME="کلینیک سلامت"
APP_URL=http://localhost:8000
APP_LOCALE=fa
APP_FALLBACK_LOCALE=fa
```

The UI is Persian/RTL and dates are displayed with the Jalali calendar (`morilog/jalali`), while all
date/time values are stored as Gregorian in the database.

### Database

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clinic
DB_USERNAME=root
DB_PASSWORD=
```

> ⚠️ `.env.example` ships with `DB_CONNECTION=sqlite`. Switch it to `mysql` (as above) for the intended
> setup. Make sure no key in `.env` has leading whitespace — it breaks the parser.

### Mail

```env
MAIL_MAILER=smtp          # `log` is the default and is fine for local development
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS="clinic@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

Mail is used by the booking notification. Reminders and slot-opened notices go through the database
channel and the SMS channel.

### SMS (optional)

`app/Notifications/Channels/SmsChannel.php` calls the Kavenegar API. To enable it, add the credentials
to `.env` and a matching `kavenegar` entry in `config/services.php`:

```env
KAVENEGAR_API_KEY=
KAVENEGAR_SENDER=
```

Without those keys the channel fails silently and logs a warning — nothing else breaks.

### Payment

Online payment uses `shetabit/payment` (default gateway: Zarinpal). Publish the config and set your
merchant credentials before enabling it:

```bash
php artisan vendor:publish --provider="Shetabit\Payment\PaymentServiceProvider"
```

Set the gateway `callbackUrl` to `{APP_URL}/payment/callback`. The verify/callback half of the flow is
implemented (`PaymentGatewayService::verify()`); the purchase step is not yet wired to a UI action — see
the [Roadmap](#️-roadmap--نقشه-راه). Cash and card payments are recorded manually per appointment today.

### Storage, queue & scheduler

```env
FILESYSTEM_DISK=local     # medical documents are stored on the private local disk
QUEUE_CONNECTION=database
CACHE_STORE=database
SESSION_DRIVER=database
```

Run `php artisan storage:link` once. For the 24-hour appointment reminders, run Laravel's scheduler
(`appointments:remind` is registered for 10:00 daily):

```bash
* * * * * cd /path/to/clinic && php artisan schedule:run >> /dev/null 2>&1
```

---

## 👥 Demo Accounts — حساب‌های نمونه

`php artisan migrate --seed` creates a realistic demo clinic: 6 specialties, 5 doctors with weekly
schedules (09:00–13:00 and 16:00–20:00, 15-minute slots), 8 patients, past and upcoming appointments with
payments, approved reviews, and prescriptions/lab documents on completed visits.

| Role | Email | Panel |
|---|---|---|
| 🛡️ **Admin** | `admin@clinic.test` | [`/admin`](http://localhost:8000/admin) |
| 📋 **Secretary** | `secretary@clinic.test` | [`/secretary`](http://localhost:8000/secretary) |
| 🩺 **Nurse** | `nurse@clinic.test` | [`/nurse`](http://localhost:8000/nurse) |
| 👨‍⚕️ **Doctors** | `doctor0@clinic.test` … `doctor4@clinic.test` | [`/doctor`](http://localhost:8000/doctor) |
| 👤 **Patients** | `patient0@clinic.test` … `patient7@clinic.test` | [`/patient`](http://localhost:8000/patient) |

<div dir="rtl" align="right">

> 🔑 **رمز عبور همه‌ی حساب‌های نمونه:** `password`
>
> این حساب‌ها فقط برای محیط توسعه و دموی محلی هستند. پیش از استفاده در محیط واقعی، seeder دمو را اجرا نکنید و رمزها را تغییر دهید.

</div>

**Suggested demo walk-through**

1. Sign in as **secretary** → register a patient, then book an appointment (pick doctor → Jalali date → free slot).
2. Sign in as **nurse** → open the triage queue widget and record vital signs for that appointment.
3. Sign in as the assigned **doctor** → add a medical note, complete the visit, issue a prescription.
4. Sign in as the **patient** → view the prescription and cancel a future appointment.
5. Sign in as **admin** → check the income chart and the appointment activity timeline.
6. Open `/waiting-room` in a guest window → watch the live queue board.

---

## 📸 Screenshots — تصاویر

| View | Preview |
|---|---|
| 🏠 Public site (home / doctors / waiting room) | `Coming soon` |
| 📊 Admin dashboard | `Coming soon` |
| 📅 Appointment management | `Coming soon` |
| 👨‍⚕️ Doctor panel | `Coming soon` |
| 👤 Patient portal | `Coming soon` |
| 📁 Medical records & prescriptions | `Coming soon` |

> Screenshots will be published under `docs/screenshots/`. Contributions welcome — see
> [Contributing](#-contributing--راهنمای-مشارکت).

---

## 🗺️ Roadmap — نقشه راه

**Implemented — پیاده‌سازی شده**

- [x] Multi-role dashboards — پنج پنل مستقل Filament با جداسازی داده
- [x] Role & permission system — ۵ نقش و ۱۴ مجوز با Spatie Permission + Policy‌ها
- [x] Appointment system — برنامه‌ی هفتگی، استثنای تاریخ، اسلات آزاد، جلوگیری از تداخل، لغو/جابه‌جایی
- [x] Jalali calendar & RTL UI — تقویم شمسی در فرم‌ها و رابط راست‌به‌چپ
- [x] Medical documents & prescriptions — آپلود روی دیسک خصوصی با Media Library
- [x] Vital signs & triage queue — ثبت چندباره‌ی علائم حیاتی و صف تریاژ
- [x] Payments — ثبت پرداخت نقدی/کارتی روی نوبت با محاسبه‌ی تخفیف
- [x] Activity logs — لاگ تغییرات نوبت‌ها + تایم‌لاین در پنل مدیر
- [x] Reviews & doctor ratings — نظرات با تأیید مدیر و محاسبه‌ی خودکار امتیاز
- [x] Public website — لیست پزشکان، پروفایل، اتاق انتظار زنده، تماس، سؤالات متداول
- [x] Automated tests — ۳۲ تست Pest روی دسترسی پنل‌ها، جداسازی داده و منطق اسلات‌ها

**In progress — در حال تکمیل**

- [ ] 🚧 SMS appointment reminders — Command و کانال پیامک آماده است؛ نیازمند تنظیم کلید سرویس پیامک
- [ ] 🚧 Online payment gateway — مرحله‌ی verify/callback پیاده شده؛ اتصال مرحله‌ی خرید به UI باقی مانده
- [ ] 🚧 Waiting list UI — مدل و اطلاع‌رسانی خودکار هنگام لغو نوبت فعال است؛ رابط کاربری اختصاصی ندارد
- [ ] 🚧 Recurring appointments UI — سرویس تولید نوبت‌های تکرارشونده آماده است؛ فرم/اکشن ندارد
- [ ] 🚧 Clinic settings panel — جدول تنظیمات وجود دارد؛ صفحه‌ی مدیریت آن ساخته نشده

**Planned — برنامه‌ریزی‌شده**

- [ ] Insurance management — مدیریت کامل بیمه، قراردادها و سهم بیمه‌گر
- [ ] Advanced reports & Excel export — گزارش‌های تحلیلی و خروجی Excel
- [ ] Filament Shield integration — مدیریت مجوزها از رابط کاربری
- [ ] Contact form persistence — ذخیره/ایمیل کردن پیام‌های فرم تماس
- [ ] Public self-booking — رزرو و پرداخت مستقیم از صفحه‌ی پزشک
- [ ] REST API — برای اپلیکیشن موبایل و یکپارچه‌سازی‌های بیرونی
- [ ] Mobile application — اپلیکیشن موبایل بیمار
- [ ] Docker / Sail compose — راه‌اندازی سریع تیمی

---

## 🧪 Development Standards & Testing

### Conventions

- **Laravel best practices** — thin controllers (only one, for the payment callback), fat models kept
  focused, business logic in services, side effects in observers, authorization in policies.
- **Typed domain vocabulary** — every status, role, permission and document type is a backed enum with
  Persian labels and colors, so magic strings never reach a Blade file or a migration.
- **Reusable components** — cross-panel form/table logic lives in `app/Filament/Concerns` traits
  (`AppointmentSchema`, `AppointmentTable`, `MedicalDocumentSchema`) and query scoping in
  `ScopesToDoctor` / `ScopesToPatient` / `ScopesDocumentsToPatient`. A shared Blade UI kit
  (`resources/views/components/ui/*`) backs the public site.
- **Service classes** — `SlotService`, `RecurringService`, `WaitingListService`, `PaymentGatewayService`
  are framework-agnostic and unit-testable.
- **Validation rules** — `NoOverlappingAppointment` and `MinTimeBeforeCancel` are first-class rule objects
  reused by forms and tests.
- **Fail-closed authorization** — missing permission, missing profile, or an unresolvable document owner
  all deny access rather than allow it.
- **PSR-12 formatting** via Laravel Pint; Persian user-facing strings, English code identifiers.

### Testing

The suite is **Pest** on top of PHPUnit 11, running against in-memory SQLite (`phpunit.xml`), with roles
and permissions seeded before every test.

```bash
composer test              # config:clear + artisan test
./vendor/bin/pest           # run Pest directly
./vendor/bin/pest --filter=SlotService
./vendor/bin/pint           # format code
```

```
Tests:    32 passed (128 assertions)
```

| Test file | Covers |
|---|---|
| `tests/Unit/SlotServiceTest.php` | Slot count per shift, exclusion of booked slots, holiday overrides |
| `tests/Feature/AppointmentPolicyTest.php` | Patient/doctor/admin visibility and update rights |
| `tests/Feature/NoOverlappingAppointmentTest.php` | Overlap rejected, adjacent slot accepted |
| `tests/Feature/MinTimeBeforeCancelTest.php` | 24-hour cancellation window |
| `tests/Feature/Panels/PanelAccessTest.php` | Role→panel matrix, deactivated users, role→Spatie sync |
| `tests/Feature/Panels/DataIsolationTest.php` | Per-panel query scoping + policy checks (doctor, patient, nurse, secretary) |
| `tests/Feature/Panels/PanelSmokeTest.php` | Every dashboard and resource list renders; cross-panel access returns 403 |
| `tests/Feature/Panels/SlotBookingRegressionTest.php` | Patient portal booking sets server-side patient, status and times |
| `tests/Feature/WaitingRoomTest.php` | Queue grouping, in-visit detection, track-by-mobile, filters |

> 🔧 Running the tests requires the `pdo_sqlite` PHP extension. If you see
> `could not find driver (Connection: sqlite)`, enable `extension=pdo_sqlite` in your `php.ini`.

<details>
<summary><strong>Useful commands</strong></summary>

```bash
php artisan about                 # environment overview
php artisan migrate:fresh --seed  # rebuild the demo database
php artisan appointments:remind   # dispatch next-day reminders manually
php artisan schedule:list         # scheduled tasks
php artisan filament:assets       # (re)publish panel CSS/JS — required after composer install
php artisan optimize:clear        # clear all caches
```

</details>

---

## 🤝 Contributing — راهنمای مشارکت

Contributions are very welcome — bug reports, features from the roadmap, screenshots, tests and
translations all help.

```bash
# 1. Fork the repository on GitHub, then clone your fork
git clone https://github.com/<your-username>/test-clinic.git
cd test-clinic

# 2. Create a branch
git checkout -b feature/insurance-management

# 3. Make your change, then format and test
./vendor/bin/pint
composer test

# 4. Commit and push
git commit -m "feat(insurance): add insurance provider management"
git push -u origin feature/insurance-management

# 5. Open a Pull Request against `main`
```

**Checklist before opening a PR**

- [ ] `./vendor/bin/pint` produces no changes
- [ ] `composer test` passes (add tests for new business logic — Pest preferred)
- [ ] New abilities are covered by a Policy and, where relevant, a data-isolation test
- [ ] User-facing strings are in Persian; identifiers, commits and comments in English
- [ ] The PR description explains **what** changed and **why**, with screenshots for UI work

**Branch & commit naming**

| Type | Example |
|---|---|
| Feature | `feature/appointment-export` · `feat(appointments): add Excel export` |
| Fix | `fix/slot-overlap-edge-case` · `fix(slots): exclude trailing partial slot` |
| Docs | `docs/readme-screenshots` · `docs(readme): add panel screenshots` |
| Tests | `test/payment-verify` · `test(payments): cover failed verification` |

---

## 📄 License — مجوز

Released under the **[MIT License](https://opensource.org/licenses/MIT)**.

```
MIT License

Copyright (c) 2026 Mojtaba Jahrami

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

---

## 🙏 Built With

[Laravel](https://laravel.com/) · [Filament](https://filamentphp.com/) ·
[Livewire](https://livewire.laravel.com/) · [Tailwind CSS](https://tailwindcss.com/) ·
[Alpine.js](https://alpinejs.dev/) · [Spatie Permission](https://spatie.be/docs/laravel-permission) ·
[Spatie Activity Log](https://spatie.be/docs/laravel-activitylog) ·
[Spatie Media Library](https://spatie.be/docs/laravel-medialibrary) ·
[Filament Shield](https://github.com/bezhanSalleh/filament-shield) ·
[morilog/jalali](https://github.com/morilog/jalali) ·
[shetabit/payment](https://github.com/shetabit/payment) ·
[Pest](https://pestphp.com/) · [Vazirmatn font](https://github.com/rastikerdar/vazirmatn)

<div align="center">
<br>

**اگر این پروژه برایتان مفید بود، یک ⭐ فراموش نشود!**

*If you find this project useful, consider giving it a star.*

<br>

Built with ❤️ for modern clinics — **Laravel 12 · Filament 5 · Livewire 4**

</div>

