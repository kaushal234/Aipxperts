# Ticket Booking System (Laravel 12 + Blade)

A clean, extensible Laravel 12 application that provides a BookMyShow-like experience with Blade views, Laravel Breeze authentication, Sanctum, and Spatie Roles/Permissions.

## Features

- Movies listing with seat map (rows A–L, 10 per row)
- Guest checkout: book without logging in (auto-account created; user is logged in post-booking)
- Email confirmation on booking (Mailtrap-ready)
- Customer dashboard to view/cancel bookings
- Admin dashboard at `/admin` to review bookings (filterable by movie)
- PSR-12 via Laravel Pint; comprehensive tests included
- Transactional booking/cancellation with row-level locks to prevent race conditions

## Setup Instructions

1. Requirements
   - PHP 8.2+
   - Composer
   - Node 18+ and npm
   - SQLite/MySQL/Postgres (SQLite enabled by default)

2. Install
```bash
composer install
cp .env.example .env
php artisan key:generate
```

3. Database
```bash
php artisan migrate --seed
```
Seeds:
- Roles (`admin`, `customer`)
- Default admin: `admin@yopmail.com` / `#StrongPassword123#`
- Movies: Kantara 1 / Kantara 2 with full seat maps

4. Mail (Mailtrap)
Add these to `.env` with your Mailtrap credentials:
```
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@example.com"
MAIL_FROM_NAME="Tickets"
```

5. Run
```bash
php artisan serve --port=8001
npm run dev   # optional for live asset reload
```
Open: `http://127.0.0.1:8001`

## Default Routes

- `/` → redirects to `/movies`
- `/movies` → list movies
- `/movies/{movie}` → seat map + booking form
- `/my-bookings` (auth) → customer bookings dashboard
- `/admin` (auth + admin) → admin bookings overview (with movie filter)

## Sample Credentials

Admin:
- Email: `admin@yopmail.com`
- Password: `#StrongPassword123#`

Customer:
- Register from the header, or perform a guest booking (auto-account is created and you will be logged in automatically).

## Advanced Challenge (Chosen/Implemented)

- Database Transactions & Concurrency Control:
  - Booking and cancellation are wrapped in DB transactions with `SELECT ... FOR UPDATE` row-level locks on seats and bookings to prevent race conditions.
- Role-Based Rules foundation:
  - Spatie roles (`admin`, `customer`) wired and enforced in routes/middleware; controllers leverage roles to route users to appropriate dashboards.
- Cloud Deployment Readiness:
  - `.env` driven configuration (mail, database).
  - Mail configuration ready for Mailtrap and easily swappable.
  - Queue-ready mailer (mails implement `ShouldQueue`). Ensure a queue worker runs:
    ```bash
    php artisan queue:work
    ```
    Set `.env`:
    ```
    QUEUE_CONNECTION=database
    ```
    Migrations for jobs table are included.

Planned next (optional):
- Live seat status updates using Livewire (real-time/polling) with selection caps and validation.
- Queue workers for sending mail at scale.

## Customer Flow

1) Browse `http://127.0.0.1:8001/movies` (no login required)  
2) Select a movie, pick available seat(s), enter name/email/phone, and confirm  
3) You receive a confirmation email; the app creates/logs in your account automatically  
4) You’re redirected to `My Bookings` where you can review or cancel bookings  

## Admin Flow

1) Open `http://127.0.0.1:8001/admin` and log in with admin credentials  
2) View bookings with movie/seat and customer contact details; filter by movie  

## Tests and Code Style

Run tests:
```bash
php artisan test
```
Format code (PSR-12 via Pint):
```bash
vendor/bin/pint
```

## Prompts Used During Development

The application was iteratively developed with AI assistance. Key prompts included:
- Scaffold Laravel 12 project with Breeze, Sanctum, Spatie Permissions, Debugbar, Pint; add services/repositories/contracts folders; API error handling; health endpoint and tests.
- Build a BookMyShow-like flow: movies and seats domain, booking service with transactions, mail on booking, customer/admin blades, and tests.
- Adjust routing and UX to land guests on `/movies`, add admin dashboard at `/admin`.
- Enable guest booking and auto-login after booking; ensure access to `My Bookings`.
- Admin list to show bookings with movie, seat, and customer details; add movie filter.

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
