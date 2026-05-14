FROM php:8.4-fpm

# Устанавливаем системные зависимости, включая libpq-dev для Postgres
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    libpq-dev \
    zip \
    unzip \
    git \
    curl \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_pgsql gd zip bcmath sockets \
    && docker-php-ext-install pdo_pgsql gd zip bcmath

# Копируем Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache \
    && chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# Копируем проект
COPY . .

# Ставим зависимости Laravel
RUN composer install --no-dev --optimize-autoloader

# Права на папки (чтобы Laravel мог писать логи и кэш)
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

CMD ["php-fpm"]