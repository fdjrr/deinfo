FROM composer:2 AS composer-deps

WORKDIR /app

COPY composer.json composer.lock ./

RUN composer install \
    --ignore-platform-reqs \
    --no-interaction \
    --no-plugins \
    --no-scripts \
    --no-dev \
    --prefer-dist

FROM dunglas/frankenphp:php8.3-alpine

WORKDIR /app

RUN install-php-extensions \
    pcntl \
    pdo_mysql \
    intl

RUN apk add --no-cache tar

COPY --from=composer-deps /app/vendor /app/vendor

COPY . .

RUN tar -xzf artifacts.tar.gz -C public

RUN php artisan storage:link

EXPOSE 8000

ENTRYPOINT ["php", "artisan", "octane:frankenphp"]
