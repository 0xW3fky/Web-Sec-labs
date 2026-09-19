FROM php:8.2-apache

RUN apt-get update && apt-get install -y libonig-dev \
    && docker-php-ext-install mbstring

COPY . /var/www/html/

RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
