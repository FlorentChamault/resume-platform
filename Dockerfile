# Two runtime images are built from this file:
#   --target php    PHP-FPM with the application code
#   --target nginx  nginx with static files and vhost templates

FROM composer:2 AS vendor
WORKDIR /app
COPY src/site/composer.json src/site/composer.lock ./
RUN composer install --no-dev --no-scripts --no-interaction --optimize-autoloader --ignore-platform-reqs

FROM php:8.2-fpm AS php
RUN apt-get update && apt-get install -y --no-install-recommends \
        libzip-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
        libicu-dev \
        libxml2-dev \
        libonig-dev \
        libcurl4-openssl-dev \
    && docker-php-ext-configure gd --with-jpeg --with-freetype \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        mysqli \
        gd \
        zip \
        intl \
        bcmath \
        calendar \
        exif \
        soap \
        mbstring \
        curl \
        opcache \
    && rm -rf /var/lib/apt/lists/*
ENV TZ=UTC
COPY php/php.ini /usr/local/etc/php/conf.d/zz-custom.ini
COPY src/backoffice /var/www/backoffice
COPY src/site /var/www/site
COPY --from=vendor /app/vendor /var/www/site/vendor
COPY bin /var/www/bin
RUN mkdir -p /var/www/site/uploads && chown -R www-data:www-data /var/www/site/uploads
WORKDIR /var/www
# The FPM master runs as root and drops its workers to www-data.
CMD ["php-fpm"]

FROM nginx:1.27-alpine AS nginx
RUN rm -f /etc/nginx/conf.d/default.conf
COPY nginx/nginx.conf /etc/nginx/nginx.conf
COPY nginx/templates /etc/nginx/templates
COPY src/backoffice /var/www/backoffice
COPY src/site /var/www/site
