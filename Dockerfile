# Toko Buah di Vercel: Laravel 12 dijalankan lewat FrankenPHP dalam container.
# Urutan: base -> vendor (composer) -> assets (vite) -> build -> runtime.

FROM dunglas/frankenphp:1-php8.3-bookworm AS base
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions intl zip pdo_pgsql opcache
# Kode tidak berubah saat berjalan, jadi PHP tidak perlu memeriksa ulang file tiap permintaan.
RUN printf 'opcache.validate_timestamps=0\nopcache.memory_consumption=128\nopcache.max_accelerated_files=10000\nrealpath_cache_size=4096K\nrealpath_cache_ttl=600\n' > "$PHP_INI_DIR/conf.d/zz-cepat.ini"
WORKDIR /app

# --- Paket PHP (tanpa paket pengembangan) ---
FROM base AS vendor
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

# --- CSS dan JS (Vite). Tailwind ikut memindai tampilan paginasi bawaan Laravel di vendor ---
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY vite.config.js tailwind.config.js postcss.config.js ./
COPY resources ./resources
COPY --from=vendor /app/vendor/laravel/framework/src/Illuminate/Pagination/resources ./vendor/laravel/framework/src/Illuminate/Pagination/resources
RUN npm run build

# --- Gabungkan aplikasi ---
FROM vendor AS build
COPY . .
COPY --from=assets /app/public/build ./public/build
RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && composer dump-autoload --optimize --no-dev --no-scripts \
    && php artisan package:discover --ansi \
    && php artisan view:cache \
    && php artisan route:cache

# --- Image yang dijalankan ---
FROM base AS runtime
COPY --from=build --chown=www-data:www-data /app /app
COPY Caddyfile /etc/frankenphp/Caddyfile
RUN setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp \
    && chown -R www-data:www-data /data /config

ENV PORT=80 \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    DB_CONNECTION=pgsql \
    CACHE_STORE=file \
    SESSION_DRIVER=cookie \
    QUEUE_CONNECTION=sync \
    FOTO_DISK=database \
    TUGAS_VIA_PERMINTAAN=true \
    APP_FORCE_HTTPS=true

USER www-data
CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
