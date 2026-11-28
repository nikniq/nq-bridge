# NQ Bridge

A Laravel bridge practice table with guest play and account-backed score history.

## Requirements

- PHP 8.3 or newer
- Composer

## Run locally

```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

The app's public web root is `public_html`. Configure your web server document root to that directory. Laravel's application code, environment file, storage, and dependencies must remain outside the document root.

Visitors can play a practice deal without an account. Registration and login enable a private score history. The current practice table is a single-browser demonstration against simple automated opponents; saved contract scores are entered by the player.
