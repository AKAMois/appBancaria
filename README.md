# AppBancaria

A full-stack banking demo application built with Laravel and Breeze. It simulates a simple online bank where clients manage their accounts and send money to each other via Bizum-style transfers, while an administrator manages clients, accounts, and account types.

## Features

- **Authentication** via [Laravel Breeze](https://laravel.com/docs/starter-kits#laravel-breeze) (register, login, email verification, password reset, profile management).
- **Client dashboard**
  - View personal bank accounts (`comptes`).
  - Open a new account of a given type (Savings / Current / Investments).
  - View account details and close (delete) an account.
  - Send money to another account via Bizum, and view transfer history.
- **Admin dashboard** (restricted to the seeded admin account)
  - Manage clients (view, edit, delete).
  - Manage all bank accounts (view, edit, delete).
  - Manage account types.
  - View and delete Bizum transfer records.

## Tech Stack

- [Laravel 12](https://laravel.com/) (PHP 8.2+)
- [Laravel Breeze](https://laravel.com/docs/starter-kits#laravel-breeze) with Bootstrap UI
- SQLite for local development
- [Vite](https://vitejs.dev/) for front-end asset bundling

## Data Model

| Model | Description |
|-------|--------------|
| `User` | Application account used to log in (Breeze). |
| `Client` | Personal profile linked to a `User` (DNI, date of birth, phone). |
| `TipusCompte` | Account type: Estalvi (Savings), Corrent (Current), Inversions (Investments). |
| `Compte` | A bank account owned by a `Client`, with an IBAN, alias, and balance. |
| `RegistreBizum` | A money transfer record between two accounts (origin, destination, amount, date). |

## Local Setup

Requirements: PHP 8.2+, Composer, Node.js.

```bash
git clone <this-repo-url>
cd appBancaria

composer install
npm install

cp .env.example .env
php artisan key:generate

# creates database/database.sqlite and runs migrations
touch database/database.sqlite
php artisan migrate

# creates the account types and the admin user
php artisan db:seed

npm run build
php artisan serve
```

The app will be available at `http://localhost:8000`.

### Demo credentials

The seeder creates an administrator account for testing:

- **Email:** `admin@admin.cat`
- **Password:** `admin1234`

Regular client accounts can be created through the registration form.

## License

This project is open-sourced software. The underlying [Laravel framework](https://laravel.com) is licensed under the [MIT license](https://opensource.org/licenses/MIT).
