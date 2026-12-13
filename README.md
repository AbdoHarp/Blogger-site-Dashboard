# Blogger Site Dashboard

A blog built with Laravel 12: a public site for reading tutorials, and an admin dashboard to manage categories, posts and users.

## Features

- **Public site:** home page with categories and latest posts, category pages (10 posts per page), post pages with an optional YouTube video, and an About page.
- **Admin dashboard** (`/admin/dashboard`):
  - Categories, posts and users, each list paginated (15 per page) and searchable.
  - Rich-text editor (Summernote). Images added in the editor are uploaded to `public/uploads/posts`.
  - **Published** checkbox on posts and categories. Unticked means hidden from the site.
  - **Show in navbar** checkbox on categories, to list them in the site's top menu.
- **Security:** post content is cleaned with HTMLPurifier (see `config/purifier.php`), deletes use `DELETE` requests with CSRF protection, uploads are checked by file type and size, and admins cannot delete or demote themselves.

## Requirements

- PHP 8.2 or newer, with the `mbstring`, `pdo_mysql` (or `pdo_sqlite`) and `fileinfo` extensions
- Composer
- MySQL / MariaDB (or SQLite)
- Node.js 20+ (only needed to rebuild the Vite assets)

## Installation

```bash
git clone https://github.com/AbdoHarp/Blogger-site-Dashboard.git
cd Blogger-site-Dashboard

composer install
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set:

- `APP_NAME` and `APP_DESCRIPTION`. They are shown on the home page, the footer and the About page.
- `APP_URL`
- The `DB_*` settings for your database

Then create the tables and the first admin account:

```bash
php artisan migrate
php artisan app:make-admin you@example.com
```

`app:make-admin` asks for a name and a password. If a user with that email already exists, it gives them admin rights instead.

Run the site locally:

```bash
php artisan serve
```

Open http://localhost:8000 for the site and http://localhost:8000/login to sign in to the dashboard.

## Deploying an update

```bash
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Uploaded images live in `public/uploads/category` and `public/uploads/posts`. Git does not track them, so back these folders up together with the database.

## Tests

```bash
php artisan test
```

The tests use an in-memory SQLite database, so they do not touch your real data. They also run on GitHub Actions for every push and pull request (`.github/workflows/tests.yml`).

## Project structure

| Path | Contents |
|---|---|
| `app/Http/Controllers/Admin` | Dashboard, categories, posts, users, editor image upload |
| `app/Http/Controllers/Frontend` | Public pages |
| `app/Http/Requests` | Validation for the category and post forms |
| `app/Console/Commands/MakeAdmin.php` | `php artisan app:make-admin` |
| `config/purifier.php` | Which HTML tags post content may contain |
| `resources/views/admin` | Dashboard pages |
| `resources/views/frontend` | Public pages |
| `public/assets` | CSS, JS and images used by the layouts |
