# Invoice Generator (Laravel)

Laravel app to upload CSV/TXT data, manage customers & invoices, and export **PDF invoices**.  
Includes **authentication**, **roles & permissions** (admin/user), and **SMTP email** support.

## Features
- Login/registration
- Roles & permissions (Spatie)
- Create/view/download PDF invoices (DomPDF)
- CSV/TXT upload for billing data
- Basic search & filters
- SMTP email (optional)

## Quick Start
1) Clone & install
   - `composer install`
   - `npm install && npm run build`
2) Environment
   - `cp .env.example .env`
   - `php artisan key:generate`
   - Update DB + mail values in `.env`
3) Migrate & run
   - `php artisan migrate`
   - `php artisan storage:link`
   - `php artisan serve` → open http://127.0.0.1:8000

## Notes
- **.env is not committed**. `.env.example` shows required keys.
- Roles/permissions via Spatie; protect admin pages with middleware.
- PDFs via barryvdh/laravel-dompdf.

