# CRUD Laravel Project

This is a Laravel-based CRUD (Create, Read, Update, Delete) application for managing categories, students, books, and loans. The project demonstrates basic Laravel features including routing, controllers, models, views, and database migrations.

## Project Description

The application allows users to perform CRUD operations on the following entities:

- Categorías (Categories)
- Estudiantes (Students)
- Libros (Books)
- Préstamos (Loans)

It is designed as a simple university project to showcase Laravel capabilities.

## Requirements

- PHP >= 8.0
- Composer
- Laravel Framework (version as per composer.json)
- A supported database (MySQL, SQLite, etc.)

## Installation

1. Clone the repository:

   ```bash
   git clone <repository-url>
   cd laravel
   ```

2. Install PHP dependencies using Composer:

   ```bash
   composer install
   ```

3. Copy the example environment file and configure your environment variables:

   ```bash
   cp .env.example .env
   ```

   Update `.env` with your database credentials and other settings.

4. Generate the application key:

   ```bash
   php artisan key:generate
   ```

5. Set up the database:
   - You can import the provided SQL file `crud_laravel.sql` into your database.
   - Or run migrations and seeders:
     ```bash
     php artisan migrate --seed
     ```

## Running the Application

Start the Laravel development server:

```bash
php artisan serve
```

Then open your browser and navigate to `http://localhost:8000`.

## Project Structure Overview

- `app/Models/` - Eloquent models for the entities.
- `app/Http/Controllers/` - Controllers handling HTTP requests.
- `resources/views/` - Blade templates for the UI.
- `database/migrations/` - Database schema migrations.
- `database/seeders/` - Database seeders for initial data.

## Usage

Use the web interface to manage categories, students, books, and loans. The UI provides lists and forms for CRUD operations.

## License

This project uses the [MIT license](https://opensource.org/licenses/MIT).

---
