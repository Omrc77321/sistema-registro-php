FROM php:8.2-apache

# Habilitar mod_rewrite para Apache
RUN a2enmod rewrite

# Instalar extensiones de PHP para MySQL
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Copiar todos los archivos del proyecto a la raíz de Apache
COPY . /var/www/html/

# Asignar permisos correctos al usuario de Apache para evitar errores 403 Forbidden
RUN chown -R www-data:www-data /var/www/html && chmod -R 755 /var/www/html
