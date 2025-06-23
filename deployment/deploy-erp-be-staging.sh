#!/bin/bash

echo "🚀 Starting staging deployment..."

git pull origin staging

sudo docker compose -f docker-compose.staging.yml up -d --build

sudo docker compose -f docker-compose.staging.yml exec erp-be-app bash -c "
  php artisan down &&
  php artisan migrate:fresh --seed &&
  php artisan view:clear &&
  php artisan up
"

echo "✅ Staging deployment complete."