#!/bin/bash

# echo "🧨 Wiping database..."
# php artisan db:wipe --force

# echo "🔄 Running Laravel migrations..."
# php artisan migrate --force

# echo "🌱 Running Laravel seeders..."
# php artisan db:seed --force

# echo "🌱 Running Laravel CalendarSeeder2025"
# php artisan db:seed --class=CalendarSeeder2025 --force

echo "🧨 Resetting storage symlink..."
php artisan storage:link || true

echo "🚀 Starting Apache server..."
apache2-foreground