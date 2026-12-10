#!/bin/bash
set -e

# Démarrer MariaDB
service mariadb start

# Attendre que MariaDB soit prêt
until mysql -uroot -e "SELECT 1;" >/dev/null 2>&1; do
    echo "Waiting for MariaDB..."
    sleep 1
done

# Créer la base, la table et l'utilisateur (sans effet s'ils existent déjà)
mysql -uroot < /init.sql

# Démarrer Apache au premier plan
exec apache2-foreground
