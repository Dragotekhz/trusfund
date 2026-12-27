# TrustedFundsLtd (`trustedfundsltd.com`)

A clean, mobile-app-styled **PHP 8.3** crypto & multi-asset trading and portfolio platform rebuilt from `D:\matrix.zip` + `D:\matrix_database.sql` for **Railway** auto-deployment and **Resend** transactional email.

## Quick Start (Localhost)

Double-click **`start-local.bat`** or run:

```powershell
php -S localhost:8000 -t public public/index.php
```

Open **`http://localhost:8000`**. Local SQLite (`database/trustedfunds.sqlite`) auto-creates and seeds demo data on first load.

## Local Test Credentials (Change Before Production)

- **Client Command Center** (`/login`): `demo@trustedfundsltd.com` / `Demo@2026!`
- **Admin Console** (`/admin/login`): `admin` / `Admin@2026!`

## Deploying on Railway (Git Auto-Deploy + Resend + MySQL)

1. Push this directory to your GitHub repository (never commit `.env` or `*.sqlite`).
2. In **Railway**, create a new project from your GitHub repo (`railway.json`, `Procfile`, and `composer.json` are pre-configured).
3. Add a **MySQL** service in Railway and import `database/schema_mysql.sql` (or link `MYSQL*` variables—Railway injects `MYSQLHOST`, `MYSQLPORT`, `MYSQLDATABASE`, `MYSQLUSER`, `MYSQLPASSWORD` automatically).
4. In your Railway web service **Variables**, add:
   - `APP_ENV=production`
   - `APP_URL=https://trustedfundsltd.com`
   - `RESEND_API_KEY=re_...`
   - `MAIL_FROM=noreply@trustedfundsltd.com` (verify `trustedfundsltd.com` domain in Resend)
5. Every `git push` to your connected branch will auto-deploy on Railway.
