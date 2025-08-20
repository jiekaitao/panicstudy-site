FROM php:7.4-apache

# Install PDO MySQL extension and other required extensions
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Enable Apache modules
RUN a2enmod rewrite
RUN a2enmod headers

# Set ServerName to suppress warning
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

# Set proper permissions
RUN chown -R www-data:www-data /var/www/html

# Copy our custom .htaccess file for local development
COPY .htaccess.local /var/www/html/.htaccess