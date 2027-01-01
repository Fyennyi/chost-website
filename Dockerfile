FROM composer:2 AS build

WORKDIR /srv/app
ENV APP_ENV=prod \
	APP_DEBUG=0 \
	APP_SECRET=build-only-secret \
	SITE_CONTROL_PANEL_URL=https://cpanel.chost.pp.ua

COPY . .
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress --classmap-authoritative

FROM php:8.4-fpm-alpine AS php

WORKDIR /srv/app
COPY --from=build --chown=www-data:www-data /srv/app /srv/app
RUN apk add --no-cache sqlite-libs libxml2 \
	&& apk add --no-cache --virtual .build-deps sqlite-dev libxml2-dev \
	&& docker-php-ext-install pdo_sqlite simplexml \
	&& apk del .build-deps \
	&& mkdir -p var/cache var/log var/data \
	&& chown -R www-data:www-data var

ENV APP_ENV=prod \
	APP_DEBUG=0

CMD ["php-fpm", "-F"]

FROM caddy:2-alpine AS web

COPY --from=build /srv/app/public /srv/app/public
COPY deploy/Caddyfile /etc/caddy/Caddyfile
