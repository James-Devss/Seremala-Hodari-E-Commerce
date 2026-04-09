#!/usr/bin/env bash
# exit on error
set -o errexit

# Install PHP dependencies
composer install --optimize-autoloader --no-dev

# Install Node modules and compile frontend assets (Tailwind/Alpine)
npm install
npm run build

# Run database migrations
php artisan migrate --force