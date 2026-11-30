# DALANG — Daur Ulang Marketplace

DALANG is a Laravel-based marketplace developed as a team project, focusing on recycled and reusable products. The application explores product listings, customer orders, and checkout workflows.

## Project overview

- Product catalog and ordering workflow for recycled products.
- Customer-facing e-commerce interface and administrative functionality.
- PDF document generation and spreadsheet export dependencies.
- Payment integration code using Midtrans PHP SDK. A configured merchant account and valid credentials are required for live transactions.

**Status:** Academic/team project. Payment and deployment flows should be tested with appropriate sandbox credentials before use; this README does not imply a live payment service.

## Tech stack

PHP 8.2+, Laravel 11, MySQL, Blade, Composer, Node.js/npm, Laravel Breeze, Dompdf, Laravel Excel, and Midtrans PHP SDK.

## Run locally

```bash
git clone https://github.com/KahfiFauzan/DALANG_TIM_343_SI4610.git
cd DALANG_TIM_343_SI4610
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Configure the database connection in `.env`, create the corresponding local database, then run:

```bash
php artisan migrate
npm run dev
php artisan serve
```

Run `npm run dev` and `php artisan serve` in separate terminals. If the project requires seeded sample records, review the available seeders before running them.

## Configuration and safety

- Keep `.env`, payment API secrets, SMTP passwords, and private credentials out of Git.
- Use test credentials for payment development.
- Inspect existing routes, migrations, and controllers before deploying or handling real orders.

## Portfolio

[Explore my portfolio](https://kahfifauzan.github.io/) · [GitHub profile](https://github.com/KahfiFauzan)
