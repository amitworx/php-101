# syntax=docker/dockerfile:1

# Stage 1: fetch the packages
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.loc[k] ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --no-dev --classmap-authoritative

# Stage 2: PHP with what we need
FROM php:8.5-fpm-alpine AS base
RUN apk add --no-cache libpq \
    && apk add --no-cache --virtual .build libpq-dev $PHPIZE_DEPS \
    && docker-php-ext-install -j"$(nproc)" pdo_pgsql \
    && apk del .build
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY docker/app.ini "$PHP_INI_DIR/conf.d/app.ini"
WORKDIR /app

# Stage 3a: for development, the code comes in from outside
FROM base AS dev
RUN cp "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]

# Stage 3b: for the live server, everything is inside
FROM base AS live
ARG RELEASE=unknown
ENV RELEASE=$RELEASE
COPY --from=vendor /app /app
RUN mkdir -p var && chown www-data:www-data var
USER www-data
HEALTHCHECK --interval=10s --timeout=3s CMD php -r 'exit(@fsockopen("127.0.0.1", 9000) ? 0 : 1);'
