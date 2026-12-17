# Entorno de desarrollo de Arrayanes Citas: PHP + Apache
# La versión de PHP se toma de PHP_VERSION en .env (el laboratorio usa PHP 8.5)
ARG PHP_VERSION=8.5
FROM php:${PHP_VERSION}-apache

# Extensión PDO para MySQL (la única que necesita el aplicativo)
RUN docker-php-ext-install pdo_mysql

# Configuración de PHP para desarrollo y de Apache para servir en /arrayanes
COPY php.ini /usr/local/etc/php/conf.d/zz-arrayanes.ini
COPY arrayanes.conf /etc/apache2/conf-available/arrayanes.conf
RUN a2enconf arrayanes \
    && chown www-data:www-data /var/www/html

WORKDIR /var/www/html/arrayanes
