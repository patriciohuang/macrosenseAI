FROM php:fpm

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git unzip libzip-dev libjpeg-dev libpng-dev libwebp-dev \
        libmagickwand-dev imagemagick \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install pdo pdo_mysql gd \
    && pecl install imagick \
    && docker-php-ext-enable imagick \
    && curl -sS https://getcomposer.org/installer -o composer-setup.php \
    && php composer-setup.php --install-dir=/usr/local/bin --filename=composer \
    && rm composer-setup.php \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /app
ENV COMPOSER_ALLOW_SUPERUSER=1
CMD ["sh", "-lc", "[ -f vendor/autoload.php ] || composer install --no-interaction --no-progress; exec php-fpm"]