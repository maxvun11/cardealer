# Pythogorax Car Dealer

Laravel 12 car dealership site: customers browse brands and models, book car viewings and service appointments, and send contact messages. Admins manage the inventory and see every booking and message.

## Setup

Requires PHP 8.2+ and Composer. There is no frontend build step.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Seeded accounts, for local development only (password `password`):

| Email | Role |
|-------|------|
| admin@example.com | admin |
| test@example.com | user |

Registration always creates a `user`. To promote one, run `php artisan tinker` and then:

```php
User::where('email', 'someone@example.com')->update(['role' => 'admin']);
```

## Tests

```bash
php artisan test
```

Tests use an in-memory SQLite database.
