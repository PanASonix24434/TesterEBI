#!/bin/bash

# Navigate to project directory
cd /var/www/html/elesen2 || exit

# Pull latest code from main branch only
git checkout main
git pull origin main

# Set permissions
sudo chown -R apache:apache storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

# Clear and cache configs/routes/views
php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:clear
php artisan view:cache

echo "Deployment finished successfully!"

