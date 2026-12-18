FROM node:26-alpine AS deps
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --omit=dev

FROM composer:2 AS phpdeps
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-plugins --no-scripts --no-interaction --prefer-dist

FROM php:8.6-apache
RUN mkdir -p /var/lib/lernzeit && chown www-data:www-data /var/lib/lernzeit
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY --from=phpdeps /app/vendor /var/www/vendor
COPY --from=deps /app/node_modules /var/www/html/node_modules
COPY . /var/www/html/
CMD ["sh", "-c", "chown www-data:www-data /var/lib/lernzeit 2>/dev/null; exec apache2-foreground"]
