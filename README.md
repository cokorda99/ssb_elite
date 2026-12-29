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

Change this password after the first login.

## Included modules
- Admin login/logout
- Dashboard summary
- Student CRUD, including parent/guardian name and WhatsApp
- Individual monthly SPP amount for each student, set and edited by admin
- Age-group management for training organization only
- Monthly invoice generation using each student's own SPP amount
- Payment recording (cash/bank transfer; partial or full)
- Payment history and basic monthly report

## Individual SPP rules
- SPP is stored in `students.monthly_spp`; it is not calculated from the age group.
- Admin must enter a monthly SPP amount when creating or editing a student.
- Invoice generation skips active students whose monthly SPP is zero or has not been set.
- Each generated invoice stores a copy of the student's SPP amount for that billing period. Updating a student's SPP later does not change invoices that already exist.
- The `monthly_fee` column on the original `age_groups` table is retained only for compatibility with existing installations and is no longer used by the application.

## Existing installation upgrade
If this project is already installed, back up the database and files first, copy the updated files into the Laravel project, then run:
```bash
php artisan migrate
```
Edit each existing student and set their individual monthly SPP before generating the next month's invoices.

## Notes
Before production, configure HTTPS, backups, and change the seeded password.
