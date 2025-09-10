FROM php:8.3-fpm

# System dependencies
RUN apt-get update && apt-get install -y \
    git unzip libpq-dev libzip-dev libicu-dev libonig-dev \
 && docker-php-ext-install pdo pdo_pgsql opcache intl zip \
 && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
# Source will be bind-mounted by docker-compose

# PHP-FPM config overrides
COPY docker/app/php.ini /usr/local/etc/php/conf.d/zz-app.ini

CMD ["php-fpm","-F"]
