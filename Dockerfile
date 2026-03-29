FROM php:8.2-apache

# Install PDO MySQL extension required for database connections
RUN docker-php-ext-install pdo pdo_mysql