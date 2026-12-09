# Clinic Booking — Phase 2 (Laravel)

SENG 494 group project, Option 4. The Phase 1 app rebuilt and extended in Laravel 12 (also works on 11)
with Breeze authentication, roles, a photo upload and AJAX live search.

This folder holds **only the files the team wrote**. They go on top of a fresh Laravel + Breeze install.

## Setup

Requirements: PHP 8.2+, Composer, Node 18+, MySQL.

```bash
# 1. Fresh Laravel app with Breeze (Blade stack)
composer create-project laravel/laravel clinic-laravel
cd clinic-laravel
composer require laravel/breeze --dev
php artisan breeze:install blade      # answer "no" to dark mode, pick PHPUnit or Pest

# 2. Copy this folder's app/, bootstrap/, database/, resources/, routes/ over the new app
#    (say yes to overwrite routes/web.php, bootstrap/app.php and app/Models/User.php)

# 3. Database: edit .env
#    DB_CONNECTION=mysql
#    DB_DATABASE=clinic_laravel
#    DB_USERNAME=root
#    DB_PASSWORD=
#    APP_URL=http://localhost:8000      (must match the address you open, or photos won't show)
php artisan migrate:fresh --seed
php artisan storage:link              # makes uploaded photos visible at /storage/...

# 4. Front end and server
npm install && npm run build
php artisan serve
```

Then add the menu links: open `resources/views/layouts/navigation.blade.php` and, right after the
**Dashboard** `<x-nav-link>`, add:

```blade
<x-nav-link :href="route('doctors.index')" :active="request()->routeIs('doctors.*')">Doctors</x-nav-link>
<x-nav-link :href="route('appointments.index')" :active="request()->routeIs('appointments.*')">Appointments</x-nav-link>
```

Do the same with `<x-responsive-nav-link>` in the mobile menu lower in the same file.
Run `npm run build` again after any view change that adds new Tailwind classes.

**Demo logins** (seeded, change before deploying):
`admin@clinic.test / password` (admin) and `user@clinic.test / password` (user).

## What is where (mapped to the marking criteria)

| Requirement | Files |
|---|---|
| Migrations | `database/migrations/*_add_role_to_users_table.php`, `*_create_doctors_table.php`, `*_create_appointments_table.php` |
| Seeders | `database/seeders/DatabaseSeeder.php`, `DoctorSeeder.php` (10 doctors, 30 appointments, 2 users) |
| `hasMany` / `belongsTo` | `Doctor::appointments()`, `Appointment::doctor()`, `User::appointments()`, `Appointment::user()` |
| Resource controllers + routes | `DoctorController`, `AppointmentController`, `Route::resource(...)` in `routes/web.php` |
| Form Request validation | `app/Http/Requests/DoctorRequest.php`, `AppointmentRequest.php` |
| Pagination | `paginate(6)` doctors, `paginate(10)` appointments, `{{ $x->links() }}` in views |
| Blade layout | Breeze `x-app-layout` used by every page |
| Components (3) | `x-flash`, `x-status-badge`, `x-doctor-card` in `resources/views/components/` |
| `@csrf` + old input | every form; `old('field', $model->field)` in both `_form.blade.php` files |
| Breeze auth | login, register, password reset, profile |
| Roles via middleware | `EnsureUserIsAdmin` registered as `admin` in `bootstrap/app.php`; guards doctor create/edit/delete |
| File upload | doctor photo → `store('doctors', 'public')`, old file deleted on replace/delete |
| Bonus AJAX | live doctor search: `GET /doctors/search` returns JSON, script in `doctors/index.blade.php` |

## Roles

| | Guest | User | Admin |
|---|---|---|---|
| Register / log in | ✓ | | |
| Browse and search doctors | | ✓ | ✓ |
| Book appointments | | ✓ | ✓ |
| See / edit / delete appointments | | own only | all |
| Mark appointment *completed* | | | ✓ |
| Add / edit / delete doctors, upload photo | | | ✓ |

A new account registered through Breeze is always a **user**: `role` is not mass-assignable.

## Validation rules

- **Appointment:** doctor exists; patient name 3–100; phone 9–15 digits; date `Y-m-d` and not in the
  past for new bookings; time `H:i` between 08:00 and 16:30; doctor not already booked in that slot
  (`Rule::unique` plus a DB unique index); status limited by role.
- **Doctor:** name, specialty, unique email, optional phone and bio, photo must be JPG/PNG/WebP ≤ 2 MB.

## Security notes

- `.env` is git-ignored by Laravel; no keys or passwords are committed.
- Blade `{{ }}` escapes all output; no `{!! !!}` is used.
- All forms use `@csrf`; delete and update use `@method('DELETE'/'PUT')`.
- Ownership is checked on edit/update/delete so users cannot open another user's booking by changing the URL.
- A doctor with appointments cannot be deleted (FK `restrictOnDelete` plus a friendly message).
