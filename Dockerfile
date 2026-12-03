FROM php:apache
COPY --from=ghcr.io/php/pie:bin /pie /usr/bin/pie

RUN apt-get update
RUN apt-get install -y autoconf pkg-config libssl-dev

RUN pie install mongodb/mongodb-extension
RUN docker-php-ext-enable mongodb
RUN echo "extension=mongodb.so" >> /usr/local/etc/php/conf.d/mongodb.ini

EXPOSE 80 443