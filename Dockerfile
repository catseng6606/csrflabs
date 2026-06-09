FROM php:8.2-apache

RUN a2enmod rewrite

RUN sed -i 's|/var/www/html|/var/www/html/src|g' /etc/apache2/sites-available/000-default.conf \
    && sed -i 's|/var/www/html|/var/www/html/src|g' /etc/apache2/apache2.conf

EXPOSE 80
