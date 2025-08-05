#!/bin/bash

# Start Apache in the background
apache2-foreground &

# Wait for the database to be ready
while ! nc -z db 3306; do   
  sleep 1
done

pwd 

cd /var/www/html

#Run composer
composer install --no-dev
# Run migrations
php artisan migrate --force

# Generate a key
php artisan key:generate --force

# Keep the container running
wait
