# Laravel-Core-Boilerplate

A clean-slate Laravel 11 boilerplate focused on pure Laravel (Blade + Bootstrap) with a fully functional Admin-RBAC system. This project avoids TALL stack or Filament components, providing a professional admin dashboard, user/role/permission CRUDs, and dynamic menu management.

## Features

- **Framework**: Laravel 11.x
- **Authentication**: Laravel Breeze (Blade/Alpine version), customized for a professional admin look
- **RBAC**: Spatie Laravel-Permission for role-based access control
  - Roles: Super Admin (all access), Manager, User
  - Permissions: CRUD-level permissions (e.g., `user-create`, `role-list`)
  - Middleware applied to all admin routes
- **Admin Dashboard**: Custom admin interface with Bootstrap 5 styling
- **Dynamic Menu Management**: Database-driven menus with permission-based visibility
- **One-Command Setup**: Custom Artisan command `php artisan project:setup` for automated installation

## Requirements

- PHP 8.2 or higher
- Composer
- Node.js and npm
- MySQL

## Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/prateekj25/laravel-boiler.git
   cd laravel-boiler
   ```

2. Run the setup command:
   ```bash
   php artisan project:setup
   ```

   This command will:
   - Create `.env` file from `.env.example`
   - Generate application key
   - Run database migrations and seed the Super Admin user
   - Install npm dependencies and build assets

3. Configure your database in the `.env` file.

4. Start the development server:
   ```bash
   php artisan serve
   ```

## Usage

- Access the admin dashboard at `/admin`
- Default Super Admin credentials (after seeding):
  - Email: admin@example.com
  - Password: password

## Project Structure

- `app/Http/Controllers/Admin/`: All admin controllers
- `resources/views/admin/`: Admin Blade templates
- `database/migrations/`: Database migrations including Spatie permission tables
- `app/Console/Commands/ProjectSetup.php`: Custom setup command

## Rules

- Framework: Laravel 11 (Pure Blade)
- Styling: Bootstrap 5 (No Tailwind unless required by Breeze)
- RBAC: Spatie Laravel-Permission only
- No Filament or Livewire components
- All Admin controllers must reside in `app/Http/Controllers/Admin`

## Contributing

Contributions are welcome! Please ensure all changes adhere to the project rules and maintain the pure Laravel approach.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).