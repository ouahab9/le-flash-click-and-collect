FROM php:8.4-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
    git unzip zip curl ca-certificates libicu-dev libzip-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
    libpq-dev gettext-base \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql pdo_pgsql intl zip bcmath gd opcache \
    && a2enmod rewrite headers \
    && curl -fsSL https://deb.nodesource.com/setup_22.x | bash - \
    && apt-get install -y --no-install-recommends nodejs \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts

COPY package.json package-lock.json ./
RUN npm ci

COPY . .

RUN npm run build \
    && composer dump-autoload --no-dev --optimize \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

COPY docker/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY docker/entrypoint.sh /usr/local/bin/leflash-entrypoint
RUN chmod +x /usr/local/bin/leflash-entrypoint

EXPOSE 10000

ENTRYPOINT ["leflash-entrypoint"]
CMD ["apache2-foreground"]
