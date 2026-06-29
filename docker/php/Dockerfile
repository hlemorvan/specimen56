FROM php:5.6-fpm

# Debian Jessie repos are archived — redirect apt to archive.debian.org
RUN echo "deb http://archive.debian.org/debian jessie main" > /etc/apt/sources.list \
    && echo "deb http://archive.debian.org/debian-security jessie/updates main" >> /etc/apt/sources.list \
    && echo 'Acquire::Check-Valid-Until "false";' > /etc/apt/apt.conf.d/99no-check-valid \
    && apt-get update \
    && apt-get install -y --allow-unauthenticated ca-certificates git unzip \
    && update-ca-certificates \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install pdo_mysql bcmath sockets

COPY php.ini /usr/local/etc/php/conf.d/app.ini

# Composer 2.2 LTS — last branch supporting PHP 5.3.2+, uses Packagist v2 API
RUN curl -sS https://getcomposer.org/download/latest-2.2.x/composer.phar -o /usr/local/bin/composer \
    && chmod +x /usr/local/bin/composer
