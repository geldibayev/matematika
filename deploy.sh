#!/bin/bash

set -e

echo "Deploying..."

php artisan down

git pull

php artisan optimize:clear

php artisan optimize

php artisan up

echo "Done!"
