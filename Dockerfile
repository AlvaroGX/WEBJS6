FROM php:8.2-apache

# Habilitar extensión MySQLi
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Copiar todos los archivos al servidor Apache
COPY . /var/www/html/

# Permisos correctos
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Exponer puerto (Railway lo asigna dinámicamente)
EXPOSE 80
