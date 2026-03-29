FROM php:8.0-apache
# PHP-nin MySQL-ə qoşulması üçün lazımi modulu yükləyirik
RUN docker-php-ext-install mysqli
# Kodlarımızı konteynerin veb qovluğuna kopyalayırıq
COPY . /var/www/html/
