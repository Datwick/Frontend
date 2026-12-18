FROM node:26-alpine AS deps
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --omit=dev

FROM php:8.6-apache
RUN mkdir -p /var/lib/lernzeit && chown www-data:www-data /var/lib/lernzeit
COPY --from=deps /app/node_modules /var/www/html/node_modules
COPY . /var/www/html/
CMD ["sh", "-c", "chown www-data:www-data /var/lib/lernzeit 2>/dev/null; exec apache2-foreground"]
