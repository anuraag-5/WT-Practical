# Start with the official PHP image with Apache (e.g., PHP 8.2)
FROM php:8.2-apache

# Install the PostgreSQL client library (libpq-dev)
# This is necessary to compile the PHP pgsql extension.
RUN apt-get update && \
    apt-get install -y libpq-dev && \
    rm -rf /var/lib/apt/lists/*

# Install the pgsql and pdo_pgsql extensions
# 'docker-php-ext-install' is the official way to compile/install
RUN docker-php-ext-install pgsql pdo_pgsql

# Configure the pgsql extension with the necessary path
# Note: This is sometimes needed depending on the base image
RUN docker-php-ext-configure pgsql -with-pgsql=/usr/local/pgsql

# Copy your application code into the webroot
COPY . /var/www/html/