# Playventory (first version)

## About

An early version of Playventory, a system for lending games and consoles. It was the starting point: the accounts, the database tables and the first pages.

The newer and more complete version is **[playventory_system](https://github.com/cjustindevs/playventory_system)**. Use that one if you want to try the system.

## What is here

- A landing page
- Registration, sign-in and password reset
- An admin dashboard page and a borrower catalog page
- A redirect after sign-in, based on the role of the user
- Tables for categories, items, borrow requests, penalties and activity logs

The dashboard and catalog are first designs. Requests, returns and penalties were added in the newer version.

## Built with

| Area | Technology |
|---|---|
| Backend | PHP 8.3, Laravel 13 |
| Interface | Blade, Alpine.js, Tailwind CSS, Vite |
| Database | SQLite |

## Run it

```bash
git clone https://github.com/cjustindevs/playventory.git
cd playventory
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

Open http://127.0.0.1:8000.

## What changed in the newer version

| First version | Newer version |
|---|---|
| Catalog page only | Requests with approval and a 3-day loan period |
| Penalty table only | Late, damaged and lost item penalties |
| Dashboard page only | Counter, receipts, reports and user management |

## Author

[Carl Justin Lumanglas](https://github.com/cjustindevs)
