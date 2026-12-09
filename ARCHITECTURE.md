# Architecture — Hospital Management System

## 1. Existing Project Analysis
- **No existing project was found** in `~/workspace` when this build started. No Laravel code, no database, no prior modules to preserve.
- **PHP and Composer were not installed** on the Ubuntu 24.04 VM. Installed PHP 8.3.6 (`php8.3-cli/mbstring/xml/curl/zip/sqlite3/mysql/bcmath/gd/intl`) via apt and Composer 2.11.3 from the official phar, then created a fresh Laravel 12.76.0 project (`composer create-project laravel/laravel:^12`).
- The uploaded dashboard image was the visual reference: dark navy sidebar (#0a1931), purple gradient active menu, top stat cards, bed-occupancy donut, patients-by-department bars, 7-day trend line, appointment-status donut, today's appointments table, quick actions.
- Therefore this build is a **fresh Laravel 12 build**, not a migration of existing code. Nothing was overwritten and no data was lost.

## 2. Proposed Architecture
- **MVC + Services**: thin controllers, `CrudController` base for the 10 main resource modules, `AccountingService` / `BillingService` for all money movement. No business logic in Blade.
- **Single source of truth for navigation**: `App\Support\Menu::all()` defines the 14 menus and all submenus; `routes/web.php` registers a route for every submenu and `layouts/app.blade.php` renders the sidebar from the same array, so menu and routes cannot drift apart.
- **RBAC**: Spatie `laravel-permission`; 15 roles, permissions per module × action (`view/create/edit/delete/approve/export`). Middleware aliases registered in `bootstrap/app.php`; resource routes are grouped under `permission:view <module>`. Hiding a menu item is never the only check.
- **Accounting**: every financial transaction goes through `AccountingService::postVoucher()` inside a DB transaction; balanced debit = credit, ≥2 lines, draft vouchers never touch the ledger, posted vouchers are immutable (reversal only). Reports read only posted `journal_entry_lines`.
- **Multi-branch**: `branches` table; most core tables carry `branch_id`; seed data uses branch `CGH-01` (City General Hospital).
- **API**: `routes/api.php` exposes `/api/v1/patients|doctors|appointments` behind Sanctum for future mobile apps.
- **UI**: Blade + Bootstrap 5 + Chart.js + Font Awesome via CDN (no build step required); `layouts/app.blade.php` is the single layout.

## 3. Complete Database Structure
Money: `decimal(15,2)` everywhere. FKs, indexes on search / FK columns, soft deletes on master data.
- `users` (+`branch_id, phone, designation`, Spatie roles/permissions tables), `branches`
- `departments`, `doctors`, `patients`, `patient_documents`
- `appointments` (unique doctor+date+time enforced in code; index on doctor/date/time), `admissions`, `discharges`
- `wards`, `beds` (unique ward+bed_number, status Available/Occupied/Reserved/Cleaning/Maintenance), `bed_allocations`
- `prescriptions`, `medicines`, `medicine_batches` (FEFO-ready: batch + expiry), `pharmacy_sales`
- `lab_tests`, `lab_requests`, `lab_results`
- `invoices`, `invoice_items`, `payments`
- `suppliers`, `inventory_items`, `stock_movements`
- `employees`, `attendances` (unique employee+date), `payrolls`
- `chart_of_accounts` (hierarchical, code unique), `accounting_vouchers`, `accounting_voucher_entries`, `journal_entries`, `journal_entry_lines`
- `notifications`, `audit_logs`, `system_settings`
- Laravel defaults: `cache`, `jobs`, `sessions` (database session driver), `password_reset_tokens`
- Full migration: `database/migrations/2026_12_08_000001_create_hms_tables.php`.

## 4. Sidebar and Route Structure
Exact order (see `App\Support\Menu`): 1 Dashboard (7 submenus), 2 Patients (11), 3 Appointments (10), 4 Doctors (10), 5 Departments (6), 6 Ward & Beds (13), 7 Billing (17), 8 Pharmacy (17), 9 Lab Reports (14), 10 Inventory (15), 11 Staff (16), 12 Reports (25), 13 Settings (22), 14 Accounting (30).
- Main modules: `Route::resource()` (patients, appointments, doctors, departments, wards, billing, pharmacy, labs, inventory, staff) + `accounting/*`, `reports/{type}`, `settings`, `dashboard/*`.
- Remaining submenus: `PageController@page` — a functional, searchable, paginated list backed by the relevant model (with focused filters, e.g. Available/Occupied beds, Cancelled appointments, Low Stock). No dead links.
- Auth: `GET/POST /login`, `POST /logout`; `/` redirects to dashboard or login. Global search: `GET /search?q=`.

## 5. Development Phase Plan
| Phase | Scope | Status |
|---|---|---|
| 1 | Analysis & architecture | Done (this document) |
| 2 | Core: auth, roles/permissions, branches, departments, settings, sidebar, layout, dashboard | Done |
| 3 | Patient operations: registration, profile, doctors, appointments, OPD/IPD/Emergency scaffolding, ward/beds, nursing scaffolding | Done (core CRUD + admissions/beds; full OPD/IPD clinical workflows are list/form level) |
| 4 | Clinical: prescription, pharmacy, laboratory, radiology, OT, blood bank | Partial — prescription/pharmacy/lab models, controllers, pages done; radiology/OT/blood-bank are data models + pages, full workflows remain |
| 5 | Financial: billing, invoices, payments, advance, due, refund, insurance/corporate | Done (core) — insurance/corporate claims remain |
| 6 | Inventory & HR: suppliers, purchase, stock, employees, attendance, leave, payroll | Done (core CRUD) — purchase orders / leave workflows are list level |
| 7 | Accounting engine: CoA, vouchers, journal, auto-posting, ledgers, trial balance, P&L, balance sheet, cash flow | Done (core engine + reports) |
| 8 | Reports & integration: PDF/Excel, notifications, audit, backup/restore | Partial — report pages + packages installed; backup/restore UI is a settings page, full job remains |
| 9 | Final testing & deployment | In progress — feature tests pass locally on sqlite; production MySQL deployment not yet performed |

## 6. Critical Dependencies
- `laravel/framework ^12.0`, `php ^8.2`
- `spatie/laravel-permission ^8.6` (RBAC), `maatwebsite/excel ^4.0` (Excel exports), `barryvdh/laravel-dompdf ^3.1` (PDFs)
- Frontend (CDN, no build): Bootstrap 5.3, Chart.js 4, Font Awesome 6
- MySQL 8 in production; sqlite for local verification/tests

## 7. Implementation Priorities
1. Accounting correctness (balanced, immutable posted vouchers) — done.
2. Patient safety rules: no double booking, no double bed occupancy — done (appointment conflict check; bed status is the allocation guard).
3. RBAC on every module — done via permission middleware + seed roles.
4. Dashboard from real DB data only — done; seeders provide realistic demo data.
5. Next: radiology/OT/blood-bank workflows, insurance claims, purchase-order workflow, backup/restore jobs, patient/doctor portals, SMS/email notifications.
