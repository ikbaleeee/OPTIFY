# Build Laravel PHP dependencies and configure Apache.
FROM php:8.4-apache-bookworm AS php-base
ENV COMPOSER_ALLOW_SUPERUSER=1
WORKDIR /var/www/html
RUN apt-get update && apt-get install -y --no-install-recommends \
    git unzip libpq-dev libzip-dev libicu-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j2 pdo_pgsql bcmath intl zip gd opcache \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY . .
RUN mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

# Vite 8 requires a recent Node.js version.
FROM node:22-bookworm-slim AS assets
WORKDIR /app
COPY . .
COPY --from=php-base /var/www/html/vendor ./vendor
RUN npm ci --include=optional && npm run build

FROM php-base AS runtime
COPY --from=assets /app/public/build ./public/build
RUN a2enmod rewrite headers \
    && sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/\*:80/*:10000/; s|DocumentRoot /var/www/html|DocumentRoot /var/www/html/public|' /etc/apache2/sites-available/000-default.conf \
    && printf '%s\n' '<Directory /var/www/html/public>' '    AllowOverride All' '    Require all granted' '</Directory>' 'ServerName localhost' 'SetEnvIf X-Forwarded-Proto "^https$" HTTPS=on' > /etc/apache2/conf-available/optify.conf \
    && a2enconf optify \
    && php artisan storage:link --force \
       && chown -R www-data:www-data storage bootstrap/cache

RUN mkdir -p public/uploads/payments \
    && chown -R www-data:www-data public/uploads/payments \
    && chmod -R 775 public/uploads/payments

EXPOSE 10000
CMD ["apache2-foreground"]
