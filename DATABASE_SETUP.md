# Hospital Management System – Database Migration Fix

This package preserves the uploaded Laravel project and fixes the migration dependency order:
1. `branches` is created before `users.branch_id` references it.
2. `departments.head_doctor_id` is added as a foreign key only after `doctors` exists.
3. Rollback removes the deferred and user branch foreign keys before dropping referenced tables.

## Setup (Windows PowerShell / XAMPP)

1. Extract this ZIP over a **backup copy** of your project (do not overwrite your only copy).
2. Configure `.env`:
   - `DB_CONNECTION=mysql`
   - `DB_HOST=127.0.0.1`
   - `DB_PORT=3306`
   - `DB_DATABASE=hospital_management`
   - `DB_USERNAME=root`
   - `DB_PASSWORD=` (set your actual MySQL password)
   - `CACHE_STORE=file`
   - `SESSION_DRIVER=file`
3. In the project folder run:
   ```powershell
   php artisan optimize:clear
   php artisan migrate
   php artisan db:seed
   ```
4. Login seed credentials (only after seeding):
   - Email: `admin@hospital.local`
   - Password: `password`

**Important:** If the failed migration has partially-created tables, do not run `migrate:fresh` unless the database is disposable or backed up. For a brand-new development database, create an empty database named `hospital_management` and run the commands above.

## Database source of truth

The Laravel migration files in `database/migrations/` are the database schema source for this application. This project uses Laravel migrations rather than a separately maintained SQL dump. The corrected migration is:
`database/migrations/2026_12_08_000001_create_hms_tables.php`.

The permission tables are created by the existing Spatie permission migration. The seeders populate roles, permissions, chart of accounts, and demo hospital data.
