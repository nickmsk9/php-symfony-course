FROM php:8.4-apache
RUN apt-get update \
 && apt-get install -y --no-install-recommends unzip libicu-dev \
 && docker-php-ext-install -j4 pdo_mysql intl \
 && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY apache.conf /etc/apache2/sites-enabled/000-default.conf
WORKDIR /var/www/html
