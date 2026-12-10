# Ishtirak — generator billing & meter reading

One Laravel app with every team part merged in:

| Part | What | Main files |
|---|---|---|
| R0 Login & roles | Login with email or phone, roles, owner signs up users, change password | `AuthController`, `SignupController`, `config/pages.php` |
| R1 Subscribers | Subscribers and routes pages | `app/Livewire/Subscribers`, `app/Livewire/Routes` |
| R2 Reader | Offline phone app for meter readers + sync API | `/reader`, `app/Services/Reading*`, `app/Http/Controllers/Api/Reader` |
| R3 Billing | Tariff, generate bills, adjustments, bill & receipt PDFs | `app/Livewire/BillingPage.php`, `app/Services/Billing` |
| R4/R5 Payments & dashboard | Record payments, subscriber pay page (Whish / OMT), dashboard | `PaymentController`, `PayPageController`, `DashboardController` |

**Who sees what** is set in one place: `config/pages.php` (`roles` per page). The routes, the menu in every layout and the Home page all read it.

## Run it

Needs **PHP 8.4+** (Symfony 8 requires it), Composer, Node and MySQL / MariaDB.

```bash
composer install
npm install
copy .env.example .env        # then set DB_DATABASE, DB_PORT
php artisan key:generate
php artisan migrate --seed    # use migrate:fresh --seed only on an empty / test database
npm run build
php artisan serve
```

Local demo accounts (password `password`): `owner@ishtirak.test`, `office@ishtirak.test`, `collector@ishtirak.test`, readers `reader.a@ishtirak.test` / `reader.b@ishtirak.test`.

## Tests

```bash
php artisan test
```

The suite uses the MySQL database `ishtirak_test` (see `phpunit.xml`); create it empty first. The R2 integration tests use an in-memory SQLite database on their own.

## SQL files

`database/sql/` keeps the team's SQL exports for reference. The real schema comes from `database/migrations`.
