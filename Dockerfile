FROM php:8.3-apache

# Configuración de PHP para producción: los errores van al registro, no a la pantalla
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && docker-php-ext-install mysqli

# Bloquea el acceso directo a las carpetas internas
COPY docker/apache-pfarma.conf /etc/apache2/conf-enabled/pfarma.conf

COPY app/ /var/www/html/
