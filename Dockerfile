# Use PHP 8.1 with Apache
FROM php:8.1-apache

# Install system dependencies
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    curl \
    unzip \
    netcat-openbsd \
    git \
    libzip-dev

# Install Composer globally
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Clear out the existing APT lists
RUN rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Set working directory
WORKDIR /var/www

# Clear out the existing web directory and copy the Laravel project into it
RUN rm -rf /var/www/html
COPY . /var/www/html

RUN pwd
# Debugging: List contents of the current directory
RUN ls

# Run Composer install to install the dependencies
RUN composer install --no-dev --working-dir=/var/www/html

RUN pwd

# Debugging: List contents of the current directory
RUN ls


# Set ownership and permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Update Apache configuration to point to Laravel's public directory
RUN sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Expose port 80
EXPOSE 80


# CMD ["/start.sh"]
CMD ["/var/www/html/start.sh"]
