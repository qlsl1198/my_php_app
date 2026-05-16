FROM php:8.3-apache

RUN docker-php-ext-install mysqli
RUN echo "DirectoryIndex login.html index.php index.html" > /etc/apache2/conf-available/directory-index.conf \
    && a2enconf directory-index

WORKDIR /var/www/html

COPY . /var/www/html/

RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
