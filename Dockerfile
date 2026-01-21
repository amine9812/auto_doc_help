FROM php:8.3-cli

RUN apt-get update \
    && apt-get install -y git unzip zip curl nodejs npm \
    && docker-php-ext-install pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

COPY . /var/www/html

RUN php ./composer install --no-interaction --prefer-dist \
    && npm install \
    && npm run build

EXPOSE 8000

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
