# Restaurant Order Management System

Laravel 12 college project to record, view, update, delete, search and filter restaurant orders.

**Tech:** PHP 8.2+, Laravel 12, MySQL, Blade, Bootstrap 5

## Run on Windows (Laragon)

1. Unzip into `C:\laragon\www\restaurant-order-system`.
2. Start Laragon and click **Start All**.
3. Create a MySQL database named `restaurant_orders_app` (Laragon > Database).
4. Open Laragon's Terminal in the project folder and run:

```
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

5. Open http://127.0.0.1:8000

`composer install` needs internet the first time. If your MySQL has a password, set `DB_PASSWORD` in `.env`.

## Project structure

| Path | Purpose |
|---|---|
| `routes/web.php` | URLs |
| `app/Http/Controllers/OrderController.php` | CRUD, search, filter |
| `app/Http/Requests/OrderRequest.php` | Validation |
| `app/Models` | `Order`, `OrderItem` |
| `database/migrations` | Tables |
| `resources/views` | Blade pages |
| `public/css` | Styling |
