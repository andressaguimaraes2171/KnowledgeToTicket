FROM php:8.3-cli

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    librabbitmq-dev \
    libpq-dev \
    libzip-dev \
    && pecl install amqp \
    && docker-php-ext-enable amqp \
    && docker-php-ext-install pdo pdo_pgsql zip sockets \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
