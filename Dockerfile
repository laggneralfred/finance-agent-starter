# -------------------------------------------------------
# Stage 1: Composer dependencies
# -------------------------------------------------------
FROM composer:2 AS vendor

WORKDIR /app

# Copy only composer files first for better caching
COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-scripts --no-progress --no-interaction

# -------------------------------------------------------
# Stage 2: Node build (for Vite assets)
# -------------------------------------------------------
FROM node:20 AS node

WORKDIR /app

# Copy only package files first for better caching
COPY package.json package-lock.json ./

# Install all deps (including dev) so Vite is available
RUN npm install

# Copy source and build assets
COPY . .
RUN npm run build

# -------------------------------------------------------
# Stage 3: PHP runtime (lean)
# -------------------------------------------------------
FROM php:8.2-fpm

# Install system dependencies + PHP extensions
RUN apt-get update -y && apt-get install -y --no-install-recommends \
    git curl unzip libpq-dev libzip-dev \
    && docker-php-ext-install pdo_pgsql zip bcmath \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

# Copy vendor deps from Composer stage
COPY --from=vendor /app/vendor ./vendor

# Copy compiled assets from Node stage
COPY --from=node /app/public ./public

# Copy the rest of the app (ignores vendor/node_modules thanks to .dockerignore)
COPY . .

# Fix permissions
RUN chown -R www-data:www-data storage bootstrap/cache && \
    chmod -R ug+rwX storage bootstrap/cache && \
    su www-data -s /bin/sh -c "test -w storage && test -w bootstrap/cache"

# Entrypoint
CMD ["php-fpm"]

