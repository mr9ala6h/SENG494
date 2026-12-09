# Team

| Member | Student ID | Role |
|---|---|---|
| Mohammed Al-Zaqdi (202308494) | | Team leader |
| Mohammed Al-Anazi (202103450) | | Developer |
| Abdulaziz Al-Tamimi (202206021) | | Developer |

## Task split (every member codes in both phases and presents their part)

| | Mohammed Al-Zaqdi (leader) | Mohammed Al-Anazi | Abdulaziz Al-Tamimi |
|---|---|---|---|
| **Phase 1** | `database/schema.sql`, `core/Database.php`, `core/Model.php`, models (`Appointment`, `Doctor`, `User`) | `core/Router.php`, `public/index.php`, `AppointmentController`, `core/Validator.php` | Views (`layouts/`, `appointments/`, `auth/`), `css/app.css`, `core/Session.php` (Session, Auth, Csrf), `AuthController` |
| **Phase 2** | Migrations, models + relationships, seeders, `DoctorController` + photo upload | `AppointmentController`, `AppointmentRequest`, `DoctorRequest`, `routes/web.php`, pagination | Breeze install, `EnsureUserIsAdmin` + `bootstrap/app.php`, Blade views, 3 components, AJAX live search |
| **Other** | Repo setup (instructor added), PR reviews, meeting log | READMEs, screen recording / deployment | Declaration, security checklist |

## Pull-request reviewers

| Author | Reviewer |
|---|---|
| Mohammed Al-Zaqdi | Mohammed Al-Anazi |
| Mohammed Al-Anazi | Abdulaziz Al-Tamimi |
| Abdulaziz Al-Tamimi | Mohammed Al-Zaqdi |

## Presentation order (about 3 minutes each)

1. **Mohammed Al-Zaqdi** — the schema and the doctor/appointment relationship, from SQL foreign key (Phase 1) to `hasMany`/`belongsTo` (Phase 2); seeders; photo upload with Laravel Storage.
2. **Mohammed Al-Anazi** — how a request travels: `index.php` → Router → controller → model (Phase 1) vs resource routes and controllers (Phase 2); validation in `Validator` vs Form Requests; pagination.
3. **Abdulaziz Al-Tamimi** — layouts and components, `@csrf` and old input; session login (Phase 1) vs Breeze + admin middleware (Phase 2); live search demo.
