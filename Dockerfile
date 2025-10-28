FROM php:8.2-fpm

# Установка необходимых расширений
RUN docker-php-ext-install pdo pdo_mysql

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8080"]

WORKDIR /var/www/html