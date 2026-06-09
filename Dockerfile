FROM php:8.4-fpm-alpine

RUN apk add --no-cache \
        $PHPIZE_DEPS \
        bash \
        git \
        icu-dev \
        linux-headers \
        libzip-dev \
        openssl-dev \
        unzip \
    && pecl install mongodb redis \
    && docker-php-ext-enable mongodb redis \
    && docker-php-ext-install intl opcache zip \
    && apk del $PHPIZE_DEPS

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY . .

CMD ["sh", "-c", "mkdir -p var/cache var/log && chmod -R 777 var && php-fpm"]
