#!/bin/bash

echo "🚀 Starting staging deployment..."

git pull origin staging

sudo docker compose -f docker-compose.staging.yml up -d --build

echo "✅ Staging deployment complete."
