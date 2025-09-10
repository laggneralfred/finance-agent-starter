#!/bin/bash
set -e

echo "🚀 Starting production deployment..."

# 1. Build images
echo "🔨 Building images..."
docker compose -f docker-compose.prod.yml build

# 2. Recreate containers
echo "📦 Starting containers..."
docker compose -f docker-compose.prod.yml up -d --force-recreate

# 3. Clear and rebuild Laravel caches
echo "🧹 Clearing and caching config..."
docker compose -f docker-compose.prod.yml exec app php artisan config:clear
docker compose -f docker-compose.prod.yml exec app php artisan config:cache
docker compose -f docker-compose.prod.yml exec app php artisan route:cache
docker compose -f docker-compose.prod.yml exec app php artisan view:cache

# 4. Run migrations
echo "📑 Running migrations..."
docker compose -f docker-compose.prod.yml exec app php artisan migrate --force

# 5. Health check
echo "💓 Checking app health..."
docker compose -f docker-compose.prod.yml exec app curl -s http://localhost/up || {
  echo "❌ Health check failed"
  exit 1
}

echo "✅ Deployment completed successfully!"
