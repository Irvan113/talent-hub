#!/bin/sh

# Copy .env if not exists
if [ ! -f .env ]; then
    cp .env.example .env
    php artisan key:generate
fi

# Wait for database
echo "Waiting for database..."
sleep 5

# Run migrations and seeders
php artisan migrate:fresh --seed --force

# Start Laravel Dev Server
php artisan serve --host=0.0.0.0 --port=8000
