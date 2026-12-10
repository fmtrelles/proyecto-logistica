# Imagen personalizada del servidor web: logistica-web:1.0
FROM php:8.4-apache

# Extensión mysqli instalada durante la construcción (no manualmente)
RUN docker-php-ext-install mysqli

WORKDIR /var/www/html

EXPOSE 80
