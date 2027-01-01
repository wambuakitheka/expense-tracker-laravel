# Expense Tracker - Laravel

A lightweight WambuLabs expense management application
built with Laravel, Blade and SQLite.

## Features

- Create, edit and delete expenses
- Predefined expense categories
- Monthly expense filtering
- Monthly totals and transaction counts
- Category-wise summaries
- Paginated expense history
- KES currency formatting
- Responsive browser interface

Amounts are stored as integer cents to avoid floating-point
rounding errors in monetary calculations.

## Installation

    composer install
    Copy-Item .env.example .env
    php artisan key:generate

Create the SQLite database if absent:

    New-Item database/database.sqlite -ItemType File

Apply migrations:

    php artisan migrate

## Running

    php artisan serve --host=127.0.0.1 --port=8001

Open http://127.0.0.1:8001.

No Node.js frontend build is required.

## Automated tests

    php artisan test

Tests use an isolated in-memory SQLite database.

## Application structure

- app/Models/Expense.php: Expense persistence
- app/Http/Controllers/ExpenseController.php: CRUD and reporting
- resources/views/: Blade interface
- database/migrations/: Database schema
- tests/Feature/: Automated tests

## Limitations

This application is designed for local, single-user use.
Public deployment requires authentication and authorization.

The application tracks manually entered expenses only.
It does not connect to bank accounts or payment providers.

## License

MIT - WambuLabs
