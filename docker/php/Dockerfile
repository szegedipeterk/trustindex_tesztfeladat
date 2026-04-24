FROM php:8.4-fpm-alpine

# Rendszerfüggőségek: git, icu (intl-hez), bash
RUN apk add --no-cache git icu-dev bash \
    && docker-php-ext-install pdo_mysql intl opcache

# OPcache és Realpath gyorsítás Windows/Docker környezethez
RUN { \
        echo 'opcache.memory_consumption=256'; \
        echo 'opcache.interned_strings_buffer=16'; \
        echo 'opcache.max_accelerated_files=20000'; \
        echo 'opcache.revalidate_freq=0'; \
        echo 'opcache.validate_timestamps=0'; \
        echo 'realpath_cache_size=4096K'; \
        echo 'realpath_cache_ttl=600'; \
    } > /usr/local/etc/php/conf.d/docker-php-ext-opcache-speed.ini

# Composer másolása
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
