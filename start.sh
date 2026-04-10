#!/bin/bash

# 1. Force permissions open for Laravel's critical folders
chmod -R 777 /var/www/html/storage
chmod -R 777 /var/www/html/bootstrap/cache

# 2. Run database migrations safely
php artisan migrate --force

# 3. Link the storage folder (ignores the error if it's already linked)
php artisan storage:link || true

# 4. Clear old caches
php artisan optimize:clear

# 5. Start the Apache web server
apache2-foreground