# Imagen para desplegar la demo en Render (plan gratuito) con SQLite dentro del contenedor.

# 1) Dependencias de PHP
FROM composer:2 AS vendor
WORKDIR /app
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts --ignore-platform-reqs

# 2) Assets con Vite
FROM node:22-alpine AS assets
WORKDIR /app
COPY --from=vendor /app /app
RUN npm ci && npm run build && rm -rf node_modules

# 3) Imagen final
FROM php:8.3-cli-alpine
WORKDIR /app
COPY --from=assets /app /app
RUN chmod +x docker/start.sh
ENV APP_ENV=production APP_DEBUG=false LOG_CHANNEL=stderr PHP_CLI_SERVER_WORKERS=4
EXPOSE 10000
CMD ["docker/start.sh"]
