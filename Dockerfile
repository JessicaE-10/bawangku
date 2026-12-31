# ==========================================
# TAHAP 1 - PHP DAN EXTENSIONS
# ==========================================

FROM dunglas/frankenphp:1-php8.4-alpine AS php-base

WORKDIR /app

RUN install-php-extensions \
    pdo_pgsql \
    pdo_sqlite \
    intl \
    mbstring \
    zip \
    gd \
    bcmath \
    exif \
    opcache

RUN cp "$PHP_INI_DIR/php.ini-production" \
       "$PHP_INI_DIR/php.ini"

# KONFIGURASI UPLOAD PHP

RUN printf '%s\n' \
    'upload_max_filesize=10M' \
    'post_max_size=16M' \
    'memory_limit=256M' \
    > "$PHP_INI_DIR/conf.d/bawangku.ini"


# ==========================================
# TAHAP 2 - COMPOSER DAN LARAVEL
# ==========================================

FROM php-base AS php-build

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN apk add --no-cache git unzip

COPY . .

# MENGHAPUS CACHE KONFIGURASI LAMA

RUN rm -f bootstrap/cache/config.php

RUN mkdir -p \
    bootstrap/cache \
    storage/app/public \
    storage/app/private \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs

RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader \
    --no-progress

# MENYIAPKAN ASSET FILAMENT

RUN php artisan filament:assets


# ==========================================
# TAHAP 3 - BUILD CSS DAN JAVASCRIPT
# ==========================================

FROM node:24-alpine AS frontend

WORKDIR /app

COPY --from=php-build /app /app

ENV VITE_APP_NAME="Bawang Goreng Bu Enny"

RUN if [ -f package-lock.json ]; then \
        npm ci; \
    else \
        npm install; \
    fi

RUN npm run build


# ==========================================
# TAHAP 4 - SERVER PRODUKSI
# ==========================================

FROM php-base AS production

WORKDIR /app

COPY --from=php-build /app /app

COPY --from=frontend /app/public/build ./public/build

COPY Caddyfile /etc/caddy/Caddyfile

RUN chown -R www-data:www-data \
    storage bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache

ENV APP_ENV=production
ENV APP_DEBUG=false
ENV PORT=80

EXPOSE 80

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]