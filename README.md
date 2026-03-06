# i360 HCM — Human Capital Management System

A full-featured Human Capital Management (HCM) web application built with **Laravel 10** and **Bootstrap 5**.

## Features

| Module | Description |
|--------|-------------|
| **Authentication** | Login, logout, forgot password, session management |
| **Dashboard** | KPI cards, Chart.js analytics, recent hires timeline |
| **Job Postings** | Create/manage open positions, status workflow |
| **Applicants** | Kanban pipeline (Applied → Screening → Interview → Offer → Hired) |
| **Interviews** | Schedule, assign interviewers, record results |
| **Offer Letters** | Generate, send, track acceptance; PDF export via DomPDF |
| **Onboarding** | New hire onboarding checklists, document uploads |
| **Performance Reviews** | Star ratings, radar chart visualization, scoring |
| **Promotions** | Request, review, approve/reject promotion requests |
| **Departments** | Card-grid view with headcount, manager assignment |
| **Positions** | Salary bands, job levels, department mapping |
| **Users & Roles** | Spatie Permission-based RBAC (Admin, HR, Manager, Employee) |
| **Settings** | App config, security policy, notification toggles, role overview |
| **Notifications** | Database notifications: new applicant, interview, promotion |
| **Reports** | Headcount, monthly hires, applicant pipeline, promotions — Chart.js |
| **Profile** | View/edit personal info, change password |

## Tech Stack

- **Backend**: Laravel 10, PHP 8.3
- **Frontend**: Bootstrap 5.3, Font Awesome 6, Chart.js 4.4, Google Fonts (Sora + DM Sans)
- **Auth/RBAC**: Spatie laravel-permission v6
- **PDF**: barryvdh/laravel-dompdf
- **Database**: MySQL

## Installation

```bash
# 1. Install dependencies
php composer.phar install

# 2. Copy and configure environment
cp .env.example .env
# Set DB_DATABASE=i360_hcm, DB_USERNAME, DB_PASSWORD

# 3. Generate app key
php artisan key:generate

# 4. Create MySQL database
# CREATE DATABASE i360_hcm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 5. Run migrations
php artisan migrate

# 6. Seed the database
php artisan db:seed

# 7. Create storage symlink
php artisan storage:link

# 8. Start the server
php artisan serve
```

## Default Admin Credentials

| Field | Value |
|-------|-------|
| Email | admin@i360hcm.com |
| Password | Admin@12345 |

## Brand Colors

| Name | Hex |
|------|-----|
| Navy | `#0D1B2A` |
| Blue | `#1565C0` |
| Gold | `#F4A900` |

---

*Original Laravel scaffolding below:*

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
