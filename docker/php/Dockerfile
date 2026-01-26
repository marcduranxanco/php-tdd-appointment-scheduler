FROM php:8.3-cli

# Dependencias del sistema
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    zip \
    && rm -rf /var/lib/apt/lists/*

# Instalar Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Extensiones PHP habituales (ajusta si las necesitas)
RUN docker-php-ext-install opcache

# Xdebug
RUN pecl install xdebug \
    && docker-php-ext-enable xdebug

# SOLO configuración, sin zend_extension
RUN { \
    echo "xdebug.mode=off"; \
    echo "xdebug.start_with_request=trigger"; \
    echo "xdebug.client_port=9003"; \
    echo "xdebug.discover_client_host=false"; \
} > /usr/local/etc/php/conf.d/xdebug-custom.ini

WORKDIR /app
