FROM php:8.2-apache-bookworm
LABEL maintainer="Prenom Nom <votre@email.com>"

ENV DEBIAN_FRONTEND=noninteractive

# Installer MariaDB + extensions PHP
RUN apt-get update && \
    apt-get install -y default-mysql-server && \
    docker-php-ext-install pdo pdo_mysql && \
    apt-get clean && rm -rf /var/lib/apt/lists/*

# Copier l'application PHP
COPY src/myapp /var/www/html/
RUN chown -R www-data:www-data /var/www/html

# Copier le script SQL d'initialisation
COPY init.sql /init.sql

# Copier le script de démarrage (et corriger les fins de ligne Windows)
COPY start.sh /start.sh
RUN sed -i 's/\r$//' /start.sh && chmod +x /start.sh

EXPOSE 80 3306
WORKDIR /var/www/html

CMD ["/bin/bash", "/start.sh"]
