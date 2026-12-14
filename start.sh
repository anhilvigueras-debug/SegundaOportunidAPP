#!/usr/bin/env bash
php artisan storage:link || true
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
php artisan migrate --force
php artisan db:seed --force || true
php artisan serve --host=0.0.0.0 --port=${PORT:-8080}