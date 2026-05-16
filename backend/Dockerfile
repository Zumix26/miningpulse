# ==========================================
# 1. БАЗОВЫЙ СЛОЙ (Системные зависимости и расширения)
# ==========================================
FROM php:8.4-fpm-alpine AS base

# На alpine сборка идет быстрее, а сам образ весит в 3-4 раза меньше (~100МБ вместо ~500МБ)
RUN apk add --no-cache \
    linux-headers \
    icu-dev \
    libpq-dev \
    libzip-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    zip \
    unzip \
    git \
    curl

RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_pgsql gd zip bcmath sockets

COPY --from=composer:2.8 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# ==========================================
# 2. СЛОЙ ДЛЯ ТЕСТИРОВАНИЯ (CI/CD: Lint, Analyze, Test)
# ==========================================
FROM base AS testing

# Сначала копируем только файлы зависимостей, чтобы закэшировать этот шаг
COPY composer.json composer.lock ./
RUN composer install --no-interaction --no-scripts --prefer-dist

# Копируем остальной код проекта
COPY . .
RUN composer dump-autoload

# ==========================================
# 3. ФИНАЛЬНЫЙ СЛОЙ ДЛЯ ПРОДАКШЕНА (Deploy)
# ==========================================
FROM base AS production

# Копируем только конфигурацию composer
COPY composer.json composer.lock ./
# Ставим только продакшен зависимости
RUN composer install --no-dev --no-interaction --no-scripts --optimize-autoloader

# Копируем код приложения
COPY . .

# Очищаем структуру и генерируем оптимизированный автозагрузчик
RUN composer dump-autoload --no-dev --classmap-authoritative

# Накатываем правильные права на папки Laravel
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

USER www-data

CMD ["php-fpm"]