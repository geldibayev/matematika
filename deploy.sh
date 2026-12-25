#!/bin/bash

set -e

echo "Deploying..."

php artisan down

git pull

composer install --no-dev --optimize-autoloader --no-interaction

php artisan optimize:clear

php artisan optimize

php artisan up

echo "Done!"
