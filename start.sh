#!/bin/bash
set -e

# Démarrer MariaDB
service mariadb start

# Attendre que MariaDB soit prêt (via mysql simple)
until mysql -uroot -e "SELECT 1;" >/dev/null 2>&1; do
    echo "Waiting for MariaDB..."
    sleep 1
done

# Démarrer Apache
apachectl -D FOREGROUND