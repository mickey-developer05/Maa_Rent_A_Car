#!/bin/bash
set -e

echo "Starting Maa_Rent_A_Car application..."

# Wait for database to be ready (with timeout)
echo "Waiting for database connection..."
for i in {1..30}; do
  if php artisan db:show > /dev/null 2>&1; then
    echo "Database is ready!"
    break
  fi
  echo "Attempt $i/30: Database not ready, waiting..."
  sleep 2
done

# Run migrations with error handling
echo "Running database migrations..."
php artisan migrate --force 2>/dev/null || echo "Migrations skipped or already run"

# Seed demo data if needed
echo "Seeding demo data..."
php artisan db:seed --force 2>/dev/null || echo "Seeding skipped"

# Clear and cache configuration
echo "Caching configuration..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Start the application
echo "Starting Laravel server..."
php artisan serve --host=0.0.0.0 --port=8000
