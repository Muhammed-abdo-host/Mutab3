<div align="center">

# Mutab3 | متابع

### Internal IT & Maintenance Ticketing System

An Arabic, right-to-left help desk application for submitting, assigning, tracking, and reporting on internal service tickets.

![PHP 8.3](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![Laravel 13](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![MySQL 8](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)
![Arabic RTL](https://img.shields.io/badge/UI-Arabic%20RTL-137368)

</div>

## Overview

Mutab3 helps a company manage internal IT and maintenance requests through one ticket workflow. Employees can follow their own requests, technicians work on tickets assigned to them, team leads manage their department's queue, administrators oversee the system, and management can review monthly reports.

The project is built as a hands-on Laravel application, from requirements and data modeling through authorization, reporting, and a responsive Blade interface.

## Features

- Role-based access for employees, technicians, team leads, administrators, and management.
- Department-aware ticket visibility and assignment.
- Ticket creation with category, priority, description, and image attachments.
- Comments and ticket history for keeping request discussions in context.
- Controlled ticket status transitions and permanent closure by the assigned technician.
- Department and category administration, plus user activation and deactivation.
- Append-only audit history for important application changes.
- Team and monthly reports with ticket, department, priority, and resolution summaries.
- Arabic right-to-left interface using IBM Plex Sans Arabic.

## Roles

| Role | Access |
| --- | --- |
| Employee | Create tickets, view their own requests, and edit a request before it is assigned. |
| Technician | View tickets assigned to them, update their progress, comment, and close work in progress. |
| Team lead | View and manage tickets in their department, assign technicians, change priority, and view team reports. |
| Admin | Manage users, departments, and categories; oversee tickets across departments; access audit history and reports. |
| Management | View monthly reports. |

Users have one role and one department. Requests without a suitable department can be routed to the **General** department.

## Ticket workflow

```text
Open → Assigned → In Progress ⇄ On Hold → Closed
```

Closing a ticket is final. The assigned technician closes it and records a closing note.

## Technology

- **Backend:** PHP 8.3, Laravel 13
- **Frontend:** Blade, Tailwind CSS, Alpine.js, Vite
- **Database:** MySQL 8
- **Arabic font:** IBM Plex Sans Arabic
- **Testing:** PHPUnit through Laravel's `php artisan test` command

## Local setup

### Requirements

- PHP 8.3 or newer with the extensions required by Laravel
- Composer
- MySQL 8
- Node.js and npm

### Install

```bash
git clone https://github.com/Muhammed-abdo-host/Mutab3.git
cd Mutab3
composer install
cp .env.example .env
php artisan key:generate
npm install
```

Create a MySQL database, then update the `DB_*` values in `.env` to match your local MySQL configuration. For example:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mutab3
DB_USERNAME=root
DB_PASSWORD=
```

Run the migrations and seed the local demo data:

```bash
php artisan migrate --seed
```

Start the Laravel and Vite development servers in separate terminals:

```bash
php artisan serve
```

```bash
npm run dev
```

Open `http://127.0.0.1:8000` in your browser.

## Demo accounts

The demo accounts below are created by the seeders only when `APP_ENV=local`. They all use the password `password`.

| Role | Email |
| --- | --- |
| Employee | `employee@example.test` |
| Employee — General department | `general.employee@example.test` |
| Employee — Maintenance department | `maintenance.employee@example.test` |
| Technician | `technician@example.test` |
| Technician — Maintenance department | `maintenance.technician@example.test` |
| Team lead | `teamlead@example.test` |
| Team lead — Maintenance department | `maintenance.teamlead@example.test` |
| Admin | `admin@example.test` |
| Management | `management@example.test` |

These are local demo credentials. Do not use them for a deployed or production environment.

## Tests and frontend build

Run the test suite:

```bash
php artisan test
```

Build frontend assets:

```bash
npm run build
```

## Project structure

```text
app/
├── Enums/          # Roles, ticket statuses, and priorities
├── Http/           # Controllers, middleware, and form requests
├── Models/         # Users, departments, categories, tickets, and history
├── Policies/       # Role- and department-based authorization
└── Services/       # Ticket workflow rules
database/
├── migrations/     # MySQL schema
└── seeders/        # Base records and local demo data
resources/views/    # Arabic Blade interface
routes/             # Web and authentication routes
tests/              # Feature and unit tests
```

## Security and configuration

- Keep `.env` local and never commit it. Configure database credentials on your own machine.
- Demo users and sample tickets are intended for local development only.
- Uploaded images are limited to 5 MB and supported image formats are validated by the application.
- User, department, and category records are deactivated instead of deleted; audit history is retained.
