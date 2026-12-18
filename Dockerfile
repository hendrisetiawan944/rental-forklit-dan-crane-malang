FROM dunglas/frankenphp:1-php8.4-bookworm AS base

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
	&& install-php-extensions pdo_mysql pdo_pgsql intl zip opcache

WORKDIR /app

FROM base AS dependencies
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts

FROM base AS runtime
COPY --from=dependencies --chown=www-data:www-data /app/vendor /app/vendor
COPY --chown=www-data:www-data . /app
COPY --chown=www-data:www-data Caddyfile /etc/frankenphp/Caddyfile

RUN composer dump-autoload --optimize \
	&& chown -R www-data:www-data /app/storage /app/bootstrap/cache /config/caddy /data/caddy

ENV PORT=80 \
	APP_ENV=production \
	APP_DEBUG=false

USER www-data
CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]