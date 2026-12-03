# ANNISTOCK - Stock Management System

A comprehensive stock management system built with Laravel.

## Technologies Used

- **PHP 8.2 / Laravel 12** with Eloquent and Blade
- **Tailwind CSS 3** with design tokens as CSS variables (Midnight Gold theme)
- **Alpine.js** for small interactions (live search, order form, menus)
- **Chart.js 4** for dashboard charts
- **Inter** and **Fraunces**, self-hosted through `@fontsource-variable`
- **DomPDF** for purchase orders
- **Vite** for the asset build

## Setup Instructions

1. Run `composer install` and `npm install`
2. Copy `.env.example` to `.env`, set your database, then run `php artisan key:generate`
3. Optionally set `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env` (otherwise a random password is printed once)
4. Run `php artisan migrate --seed` (in the `local` environment this also loads demo products and orders; set `DEMO_EMPLOYEE_EMAIL` and `DEMO_EMPLOYEE_PASSWORD` for the demo employee)
5. Run `php artisan storage:link`
6. Run `npm run build` (or `npm run dev` while developing)
7. Run `php artisan serve`
8. Run the tests with `php artisan test`

## Available Artisan Commands

The following custom Artisan commands are available to help with development and maintenance:

### Create Admin User

```
php artisan app:create-admin --email=you@example.com
```

Creates an admin account. The password is read from `ADMIN_PASSWORD` in `.env`; if that is empty, a random password is generated and printed once. No default credentials ship with the project.

To give an existing account a new random password:

```
php artisan app:reset-admin-password you@example.com
```

### Create Test Data

```
php artisan app:create-test-data
```

Creates sample categories and products for testing purposes.

### Fix Database Tables

```
php artisan app:fix-tables [table]
```

Fixes database table structure and data issues.

Arguments:
- `table`: Specific table to fix (categories, products, orders, order_items, users, all)

### Create Test Orders

```
php artisan app:create-test-order [user_id] [--count=1]
```

Creates test orders with random products.

Arguments:
- `user_id`: The ID of the user to create the order for (optional)

Options:
- `--count=1`: Number of orders to create (default: 1)

## User Roles

The system supports two user roles:

1. **Admin** - Full access to all features
2. **Employee** - Places orders, sees and cancels their own pending orders, browses products

## Features

- User Management
- Product Management
- Category Management
- Order Management (pending, processing, completed, cancelled; stock is reserved on order and returned on cancel)
- Stock movement journal, restock and stocktake adjustment (admin)
- Per-product minimum stock and low-stock alerts
- Dashboard with Analytics
- Search Functionality
- Notifications
- Profile Management

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
