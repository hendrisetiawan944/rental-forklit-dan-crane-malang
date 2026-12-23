FROM dunglas/frankenphp:1-php8.5-alpine AS base

WORKDIR /app

# Extension PHP yang umum dipakai Laravel 13 (MySQL/PDO + intl + zip)
RUN install-php-extensions \
    pdo_mysql \
    mbstring \
    intl \
    opcache \
    zip \
    exif

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy dependensi PHP dulu agar cache layer optimal
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts

# Copy seluruh source code Laravel
COPY . .

# Jalankan post-autoload scripts & pastikan folder writable
RUN composer dump-autoload --optimize \
    && mkdir -p storage/framework/{cache/data,sessions,views} storage/logs bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache \
    && ln -sfn /app/storage/app/public /app/public/storage

# Build aset Vite di stage terpisah (lebih bersih)
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY resources ./resources
COPY vite.config.* ./
RUN npm run build

# Gabungkan hasil build Vite ke image final
FROM base AS final
COPY --from=assets /app/public/build ./public/build

ENV SERVER_NAME=:8080
EXPOSE 8080

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile", "--adapter", "caddyfile"]