# StockPilot

[![Laravel](https://img.shields.io/badge/Laravel-12.x-f53003?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777bb4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![License](https://img.shields.io/badge/License-MIT-111827?style=for-the-badge)](LICENSE)

Modern inventory and order management platform built with Laravel and Filament. StockPilot centralizes products, suppliers, customers, purchases, inventory, and sales into a single admin dashboard.

## Overview

StockPilot is a web-based inventory MVP for tracking stock movement, recording purchases and orders, and monitoring key business metrics from a Filament admin panel.

## Features

- Product, supplier, customer, purchase, inventory, and order management
- Filament admin dashboard with KPI cards and sales chart widgets
- Order total, cost, and profit calculation
- Inventory updates triggered from purchases and completed orders
- Resource-based admin UI for create, edit, view, and list workflows
- Database seeders and factories for sample data

## Requirements

| Requirement | Version |
|---|---:|
| PHP | 8.2 or later |
| Laravel | 12.x |
| Node.js | 20.x or later recommended |
| Database | MySQL |
| Composer | Latest stable |

## Installation

1. Clone the repository.

	```bash
	git clone https://github.com/bilal3110/smart-inventory-system.git
	cd inventory_mvp
	```

2. Install PHP dependencies.

	```bash
	composer install
	```

3. Install JavaScript dependencies.

	```bash
	npm install
	```

4. Create your environment file and configure the app.

	```bash
	cp .env.example .env
	php artisan key:generate
	```

	Update the database settings in `.env`:

	```env
	DB_CONNECTION=mysql
	DB_HOST=127.0.0.1
	DB_PORT=3306
	DB_DATABASE=inventory_mvp
	DB_USERNAME=root
	DB_PASSWORD=
	```

5. Run migrations and seed sample data.

	```bash
	php artisan migrate
	php artisan db:seed
	```

6. Build frontend assets.

	```bash
	npm run build
	```

7. Start the application.

	```bash
	php artisan serve
	npm run dev
	```

## Usage

- Open the app in your browser and sign in to the admin panel at `/admin`.
- Manage records from the Filament resources for products, suppliers, customers, purchases, inventory, and orders.
- Use the dashboard to review revenue, order counts, profit, and sales trends.

## Project Structure

| Path | Purpose |
|---|---|
| `app/Filament/Resources` | Filament resources, pages, tables, and forms for admin CRUD |
| `app/Filament/Widgets` | Dashboard widgets such as KPIs, charts, and recent activity |
| `app/Models` | Core domain models and relationships |
| `database/migrations` | Schema definitions for inventory and sales tables |
| `database/factories` | Factory definitions for sample data |
| `database/seeders` | Seeder entry points for demo data |
| `routes/web.php` | Public web routes |
| `resources/views` | Blade views and Filament view hooks |

## API

This project does not expose a public JSON API by default. The main interface is the Filament admin panel at `/admin`.

## Contributing

1. Create a feature branch.
2. Make focused, well-tested changes.
3. Run migrations, seeders, and relevant tests before opening a pull request.
4. Keep code style consistent with the existing Laravel and Filament patterns.

## License

This project is open-sourced software licensed under the MIT License. See the `LICENSE` file if present, or add one before publishing.
