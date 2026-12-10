FROM php:8.2-apache-bookworm

ENV DEBIAN_FRONTEND=noninteractive

# Installer MariaDB + extensions PHP
RUN apt-get update && \
    apt-get install -y default-mysql-server && \
    docker-php-ext-install pdo pdo_mysql && \
    apt-get clean && rm -rf /var/lib/apt/lists/*

# Copier l’application PHP
COPY src/myapp /var/www/html/
RUN chown -R www-data:www-data /var/www/html

# Copier script start.sh
COPY start.sh /start.sh
RUN chmod +x /start.sh

EXPOSE 80 3306
WORKDIR /var/www/html

CMD ["/bin/bash", "/start.sh"]