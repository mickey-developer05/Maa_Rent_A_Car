#!/bin/bash
set -e

echo "Waiting for database to be ready..."
sleep 5

echo "Running migrations..."
php artisan migrate --force --no-interaction || true

echo "Starting Laravel application..."
php artisan serve --host=0.0.0.0 --port=8000
