# ELITE BALI FOOTBALL – Academy Management System

Starter application files for **Laravel 11 + Blade + Bootstrap 5 + MySQL**.

## 1. Create Laravel 11 project
```bash
composer create-project laravel/laravel elite-bali-football "^11.0"
cd elite-bali-football
```
Extract this package and copy its `app/`, `database/`, `resources/`, `routes/`, and `public/` folders into the Laravel project, merging folders.

## 2. Configure database
Create a MySQL database, then update `.env`:
```env
APP_NAME="ELITE BALI FOOTBALL"
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=elite_bali_football
DB_USERNAME=root
DB_PASSWORD=
```

## 3. Install and run
```bash
php artisan key:generate
php artisan migrate --seed
php artisan serve
```
Open `http://127.0.0.1:8000`.

## Default administrator
- Email: `admin@elitebalifootball.com`
- Password: `password`

Change this password after the first login. The seeder only creates the default account if it does not already exist.

## Included modules
- Admin login/logout
- Dashboard summary
- Student CRUD (including parent/guardian name and WhatsApp)
- Age-group CRUD with monthly SPP fee
- Monthly invoice generation for active students
- Payment recording (cash/bank transfer; partial or full)
- Payment history and basic monthly report

## Notes
- Age groups are assigned manually by admin. Date of birth is stored for reference.
- SPP fee is configured per age group. Use the same amount across groups if the academy uses a flat fee.
- Invoice generation uses a unique student + billing month/year pair, so running it again will not duplicate existing invoices.
- This is a starter implementation. Before production, configure HTTPS, backups, mail/WhatsApp integrations if needed, and change the seeded password.
