#!/bin/bash

# Run database migrations
php artisan migrate --force

# Start the Apache web server
apache2-foreground