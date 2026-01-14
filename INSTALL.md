# Laravel Modular Boilerplate Installation Guide

This guide details how to set up the Modular Laravel 11 application with RBAC and Dynamic Menus.

## Prerequisites

Ensure your environment meets the following requirements:
- **PHP**: >= 8.2
- **Composer**: Latest version
- **Node.js**: >= 18.x & NPM
- **Database**: SQLite, MySQL, or PostgreSQL

## One-Command Setup (Recommended)

The easiest way to set up the project is using the custom install command.

1. **Clone the repository**:
   ```bash
   git clone <repository-url>
   cd laravel-boiler
   ```

2. **Install Dependencies**:
   ```bash
   composer install
   npm install
   ```

3. **Run the Installer**:
   This command helps: generate key, migrate, seed, and build assets.
   ```bash
   php artisan app:install
   ```

4. **Access the Admin Panel**:
   - URL: [http://localhost/admin](http://localhost/admin)
   - Email: `admin@admin.com`
   - Password: `password`

---

## Manual Setup

If you prefer to run steps manually:

1. **Copy Environment File**:
   ```bash
   cp .env.example .env
   ```

2. **Generate Key**:
   ```bash
   php artisan key:generate
   ```

3. **Configure Database**:
   Set your database credentials in `.env`.

4. **Migrate & Seed**:
   ```bash
   php artisan migrate --seed
   ```
   *Note: This runs the `AclDatabaseSeeder` which sets up roles, permissions, and menus.*

5. **Build Assets**:
   ```bash
   npm run build
   ```

## Troubleshooting

- **Module Autoloading Issues**:
  If you encounter "Class not found" errors related to Modules, run:
  ```bash
  composer dump-autoload
  ```

- **Permission Issues**:
  Ensure `storage/` and `bootstrap/cache/` directories are writable.
  ```bash
  chmod -R 775 storage bootstrap/cache
  ```
