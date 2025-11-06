# Start from your base image
FROM php:8.0-apache

RUN docker-php-ext-install -j$(nproc) mysqli 

# Enable Apache rewrite module (often useful for PHP apps)
RUN a2enmod rewrite