FROM php:8.2-fpm

# Extensions alignées sur le pool PHP-FPM de prod (CloudPanel) :
# pdo_mysql/mysqli (PDO utilisé par tout le code), gd (upload/traitement d'images
# dans l'admin), zip (Kards10.zip / exports), intl, bcmath, calendar, exif, soap,
# mbstring, curl, opcache.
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

COPY php.ini /usr/local/etc/php/conf.d/zz-custom.ini

RUN sed -i \
        -e 's/^user = .*/user = root/' \
        -e 's/^group = .*/group = root/' \
        /usr/local/etc/php-fpm.d/www.conf

WORKDIR /var/www

CMD ["php-fpm", "-R"]
