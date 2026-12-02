#!/bin/sh
# Railway informa a porta em $PORT; o Apache precisa escutar nela.
PORTA="${PORT:-80}"
sed -ri "s/Listen 80/Listen ${PORTA}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORTA}>/" /etc/apache2/sites-available/000-default.conf
php /var/www/html/deploy/importar.php
exec apache2-foreground
