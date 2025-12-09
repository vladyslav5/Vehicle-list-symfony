FROM php:8.4-fpm

RUN apt-get update && apt-get install -y \
        git \
        vim \
        curl \
    libpq-dev \
    && rm -rf /var/lib/apt/lists/*

RUN pecl install xdebug \
    && docker-php-ext-enable xdebug

RUN docker-php-ext-install pdo pdo_pgsql pgsql

COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

RUN chown www-data:www-data /var/www/html/
RUN chmod 755 /var/www/html/



WORKDIR /var/www/html
COPY . /var/www/html
