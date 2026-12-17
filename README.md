# Student Portal

Student Portal is a Laravel web application and JSON API for submitting, reviewing, and managing student document requests.

## Features

- Student and administrator roles
- User registration and login
- Document request creation and management
- Request statuses: pending, approved, and rejected
- Optional JPG, PNG, or PDF attachments
- Search and status filters
- Token-based API authentication with Laravel Sanctum
- Activity logging

## Technology

- PHP 8.3 or newer
- Laravel 13
- Laravel Sanctum
- Blade and Tailwind CSS
- Vite
- SQLite
- Pest

## Prerequisites

- PHP 8.3 or newer
- Composer
- Node.js and npm

## Installation

From the project directory, run:

```powershell
composer run setup
```

This installs PHP dependencies, creates `.env` when needed, generates the application key, migrates the SQLite database, installs npm dependencies, and builds the frontend.

For a manual setup:

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate
npm run build
```

## Running the Application

Start the Laravel and Vite development servers:

```powershell
composer run dev
```

You can also start Laravel separately:

```powershell
php artisan serve
```

Open `http://127.0.0.1:8000`.

## Seeded Accounts

Create demo users and print their generated passwords:

```powershell
php artisan db:seed
```

The seeder creates:

- `admin@portal.test`
- `student1@portal.test`
- `student2@portal.test`

Passwords are generated randomly by the seeder and are shown in the terminal.

## Testing

Run the complete Pest test suite:

```powershell
php artisan test
```

Run a specific test file:

```powershell
php artisan test --compact tests/Feature/ApiRegistrationTest.php
```

## Web Interface

- `/login` - Sign in
- `/register` - Create an account
- `/requests` - View and manage document requests
- `/requests/create` - Submit a request
- `/requests/{id}/edit` - Update an eligible pending request

Students can create, view, update, and delete their own pending requests. Administrators can view requests, approve or reject pending requests, and delete reviewed requests.

## API

Send `Accept: application/json` for all API requests.

Routes that require authentication use:

```text
Authorization: Bearer <token>
```

### Authentication

| Method | Route | Request body |
|---|---|---|
| `POST` | `/api/register` | `name`, `email`, `password`, `password_confirmation` |
| `POST` | `/api/login` | `email`, `password` |
| `POST` | `/api/logout` | None |

Registration and login return a Sanctum token with a seven-day lifetime.

### Document Requests

| Method | Route | Request body |
|---|---|---|
| `GET` | `/api/requests` | None |
| `POST` | `/api/requests` | `type`, `purpose`, optional `attachment` |
| `GET` | `/api/requests/{id}` | None |
| `PATCH` | `/api/requests/{id}` | `type`, optional `other_type`, `purpose`, optional `attachment` |
| `DELETE` | `/api/requests/{id}` | None |
| `PATCH` | `/api/requests/{id}/status` | `status` |

Valid request types are:

- `Certificate of Enrollment`
- `Grades Copy`
- `ID Replacement`
- `Others`

When `type` is `Others`, `other_type` is required. Accepted attachment formats are JPG, JPEG, PNG, and PDF, with a maximum size of 2 MB. Send attachments as `multipart/form-data`.

The review status must be `approved` or `rejected`. Request editing and deletion follow the same role and ownership rules as the web interface.
