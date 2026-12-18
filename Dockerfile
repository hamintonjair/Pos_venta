FROM php:8.1-apache-bookworm

RUN apt-get update && apt-get install -y --no-install-recommends \
    ca-certificates \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) mysqli pdo pdo_mysql gd zip \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

RUN echo "error_reporting = E_ALL & ~E_DEPRECATED & ~E_NOTICE & ~E_WARNING" > /usr/local/etc/php/conf.d/ci3.ini \
    && echo "display_errors = Off" >> /usr/local/etc/php/conf.d/ci3.ini

WORKDIR /var/www/html
COPY . /var/www/html/

RUN ln -sfn /var/www/html/Assets /var/www/html/assets \
    && ln -sfn /var/www/html/Assets/Admin /var/www/html/Assets/admin \
    && chown -R www-data:www-data /var/www/html

EXPOSE 10000

CMD ["/bin/sh", "-c", "PORT=${PORT:-10000}; sed -i \"s/Listen 80/Listen ${PORT}/\" /etc/apache2/ports.conf; sed -i \"s/:80/:${PORT}/\" /etc/apache2/sites-available/000-default.conf; apache2-foreground"]
