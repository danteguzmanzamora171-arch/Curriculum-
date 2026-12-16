FROM composer:2 AS composer_bin
FROM php:8.3-cli
RUN apt-get update && apt-get install -y git unzip libsqlite3-dev libonig-dev libxml2-dev && docker-php-ext-install pdo_sqlite mbstring dom xml && rm -rf /var/lib/apt/lists/*
COPY --from=composer_bin /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY . .
RUN mkdir -p bootstrap/cache storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs /data && composer install --no-interaction --prefer-dist --no-dev --optimize-autoloader
EXPOSE 8000
CMD ["sh", "docker-entrypoint.sh"]
