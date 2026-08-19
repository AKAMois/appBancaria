# AppBancaria

A Laravel web application that simulates a simple online bank. Clients can open accounts, view their balance and transaction history, and send Bizum-style money transfers to other accounts. Admins get a back-office panel to manage clients, accounts, account types, and transfers.

## Features

### Client portal
- Registration (creates a `User` + linked `Client` profile with DNI, birth date, and phone) and login via Laravel Breeze
- Open bank accounts under one of three account types: Estalvi (Savings), Corrent (Checking), Inversions (Investments)
- Each account gets a unique auto-generated Spanish IBAN
- View account detail and full transaction history
- Delete an account (only allowed once its balance is 0)
- Send a Bizum transfer to another account by IBAN, with balance and ownership validation
- Every transfer is wrapped in a database transaction, so a debit is never recorded without its matching credit

### Admin panel
- Protected by an `isAdmin` middleware, under the `/admin` prefix
- Manage clients, accounts, and account types (view/edit/delete)
- View and delete Bizum transfer records

## Tech Stack

- [Laravel 12](https://laravel.com/) (PHP 8.2+)
- [Laravel Breeze](https://laravel.com/docs/starter-kits#breeze) for authentication scaffolding (Bootstrap UI variant)
- MySQL
- Tailwind CSS + Alpine.js, bundled with [Vite](https://vitejs.dev/)

## Data Model

| Model | Description |
|-------|--------------|
| `User` | Login credentials, shared by clients and the admin |
| `Client` | Personal profile linked 1:1 to a `User` (DNI, birth date, phone) |
| `TipusCompte` | Account type catalog (Estalvi, Corrent, Inversions) |
| `Compte` | A bank account: IBAN, alias, balance, owning client, and account type |
| `RegistreBizum` | A transfer record between a source and destination account |

## Local Setup

Requirements: PHP 8.2+, Composer, Node.js, MySQL.

```bash
git clone <this-repo-url>
cd appBancaria

composer install
npm install

cp .env.example .env
php artisan key:generate

# create the "appbancaria" database in MySQL first, then:
php artisan migrate --seed

npm run build
php artisan serve
```

This seeds the three account types and an admin user:

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@admin.cat` | `admin1234` |

Sign up a regular account from `/register` to try the client side (account creation, transfers, transaction history).

The app will be available at `http://localhost:8000`.

## License

This project is open-sourced software. The underlying [Laravel framework](https://laravel.com) is licensed under the [MIT license](https://opensource.org/licenses/MIT).
