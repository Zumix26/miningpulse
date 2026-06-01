# ==========================================
# 1. БАЗОВЫЙ СЛОЙ
# ==========================================
FROM php:8.4-fpm-alpine AS base

RUN apk add --no-cache \
    linux-headers \
    icu-dev \
    libpq-dev \
    libzip-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    zip unzip git curl

RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_pgsql gd zip bcmath sockets

COPY --from=composer:2.8 /usr/bin/composer /usr/bin/composer
COPY composer.* ./
RUN composer install --no-dev --no-interaction --no-scripts --optimize-autoloader \
    && mkdir -p /var/www/storage /var/www/bootstrap/cache \
    && chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

WORKDIR /var/www

# ==========================================
# 2. СЛОЙ ДЛЯ ТЕСТИРОВАНИЯ И РАЗРАБОТКИ
# ==========================================
FROM base AS testing

ADD https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/
RUN chmod +x /usr/local/bin/install-php-extensions \
    && install-php-extensions xdebug

# ==========================================
# 3. ФИНАЛЬНЫЙ СЛОЙ ДЛЯ ПРОДАКШЕНА
# ==========================================
FROM base AS production

COPY . .
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache
USER www-data
CMD ["php-fpm"]