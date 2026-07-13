FROM php:8.2-apache
# Copy files to the default Apache directory
COPY . /var/www/html/
RUN chmod -R 777 /var/www/html/trabalho9/

