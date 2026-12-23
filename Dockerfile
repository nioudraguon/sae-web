# PHP 8.3 avec le serveur Apache
FROM php:8.3-apache

# Extension pour se connecter à PostgreSQL
RUN apt-get update && apt-get install -y libpq-dev \
    && docker-php-ext-install pdo_pgsql

# Réglages de production : les erreurs ne s'affichent pas à l'écran
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

# Seulement Le dossier public/ qui est accessible depuis le navigateur
RUN sed -i 's#/var/www/html#/var/www/html/public#' /etc/apache2/sites-available/000-default.conf

# Journal d'accès sans les paramètres d'URL, pour ne pas y écrire le jeton de réinitialisation
RUN echo 'LogFormat "%h %t %m %U %>s" sans_jeton' > /etc/apache2/conf-enabled/journal.conf \
    && sed -i 's# combined# sans_jeton#' /etc/apache2/sites-available/000-default.conf

# Copie du site dans le serveur
COPY . /var/www/html/