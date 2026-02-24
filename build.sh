#!/usr/bin/env bash
# exit on error
set -o errexit

composer install --no-dev --optimize-autoloader

# Ensure public/storage exists or handle as needed
# php artisan storage:link

# Only run if you have a database (uncomment if needed)
# php artisan migrate --force
