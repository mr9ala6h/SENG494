# Clinic Booking — Phase 1 (Custom MVC)

SENG 494 group project, Option 4 (Clinic booking). Plain PHP 8.1+ and MySQL, no libraries.

- **Main resource:** Appointments (full CRUD)
- **Second resource:** Doctors (`appointments.doctor_id` → `doctors.id`)

## Run it (XAMPP or PHP's built-in server)

1. Import the schema: open phpMyAdmin → *Import* → `database/schema.sql`
   (or `mysql -u root -p < database/schema.sql`).
2. Copy `config/config.example.php` to `config/config.php` and enter your DB user and password.
   `config.php` is git-ignored so no password is committed.
3. Start the app:
   - Built-in server: `php -S localhost:8000 -t public public/index.php` → open http://localhost:8000
   - XAMPP: put the folder in `htdocs`, set `'base_url' => '/phase1-mvc/public'` in `config.php`,
     and open http://localhost/phase1-mvc/public (needs `mod_rewrite`; `.htaccess` is included).
4. Log in with **admin@clinic.test / password**.

## Structure

```
public/index.php          Front controller: autoload, session, routes, dispatch
core/Database.php         One shared PDO connection (exceptions, real prepared statements)
core/Model.php            Base model: all/find/create/update/delete with prepared statements + $fillable
core/Controller.php       view(), redirect(), requireLogin(), verifyCsrf()
core/Router.php           GET/POST routes with {id} parameters
core/Session.php          Session (flash data), Auth (login/logout), Csrf (tokens)
core/Validator.php        Server-side rules: required, min, max, phone, date, future, time, in …
core/helpers.php          e() for escaping, url(), csrf_field(), old()
app/models/               Appointment, Doctor, User
app/controllers/          AppointmentController (index/create/store/edit/update/delete), AuthController
app/views/layouts/        Shared header.php and footer.php
app/views/appointments/   index, create, edit, _form (shared fields)
database/schema.sql       Tables, foreign key, unique slot constraint, demo data
```

## Routes

| Method | URL | Action | Login |
|---|---|---|---|
| GET | `/appointments` | index | no |
| GET | `/appointments/create` | create | yes |
| POST | `/appointments` | store | yes |
| GET | `/appointments/{id}/edit` | edit | yes |
| POST | `/appointments/{id}` | update | yes |
| POST | `/appointments/{id}/delete` | delete | yes |
| GET/POST | `/login` | showLogin / login | — |
| POST | `/logout` | logout | yes |

## Validation and security

- Every query uses PDO prepared statements; no SQL in views.
- Every printed value goes through `e()` (`htmlspecialchars`).
- Every POST form has a CSRF token checked with `hash_equals`.
- Passwords use `password_hash` / `password_verify`; the session id is regenerated on login.
- Rules: doctor must exist, name 3–100 chars, phone 9–15 digits, date not in the past (new bookings),
  time between 08:00 and 16:30, and a doctor cannot be double-booked (also enforced by a UNIQUE key).
- Failed forms come back with error messages and the user's old input.
