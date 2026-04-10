# Use the official PHP 8.2 image with Apache web server
FROM php:8.2-apache

# Install system dependencies needed for Laravel and Render
RUN apt-get update && apt-get install -y \
    libpq-dev \
    libpng-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    curl

# Install PHP extensions (pdo_pgsql is strictly required to connect to Render's database)
RUN docker-php-ext-install pdo pdo_pgsql gd zip

# Enable Apache mod_rewrite so Laravel's routing works
RUN a2enmod rewrite

# Update Apache to point to Laravel's "public" folder instead of the root folder
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Copy Composer from the official composer image
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Install Node.js so we can compile your Tailwind CSS
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs

# Set our working directory inside the server
WORKDIR /var/www/html

# Copy all of your actual project files into the server
COPY . .

# Install Laravel dependencies and build the frontend CSS/JS
RUN composer install --optimize-autoloader --no-dev
RUN npm install && npm run build

# Give the server permission to write to the storage folders
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Make our start script executable
RUN chmod +x start.sh

# Expose port 80 to the web
EXPOSE 80

# When the server launches, run the start script
CMD ["./start.sh"]