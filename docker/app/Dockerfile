FROM php:8.4-fpm-alpine

# system packages we need to build php extensions and run artisan
RUN apk add --no-cache \
        bash \
        git \
        curl \
        unzip \
        icu-dev \
        libpq-dev \
        libzip-dev \
        oniguruma-dev \
        postgresql-client \
        nodejs \
        npm \
    && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS linux-headers

# php extensions
RUN docker-php-ext-install \
        pdo_pgsql \
        pgsql \
        intl \
        zip \
        bcmath \
        opcache

# redis via pecl
RUN pecl install redis \
    && docker-php-ext-enable redis \
    && apk del .build-deps

# composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# opcache tuned for dev
COPY docker/app/opcache.ini /usr/local/etc/php/conf.d/opcache.ini

WORKDIR /var/www/html

# run as a non-root user so file perms stay sane on the host bind mount
ARG UID=1000
ARG GID=1000
RUN addgroup -g $GID app && adduser -D -u $UID -G app app \
    && chown -R app:app /var/www/html
USER app

EXPOSE 9000
CMD ["php-fpm"]
