#!/usr/bin/env bash

cp /opt/envelope/.env.example /opt/envelope/.env
cd /opt/envelope
composer config --no-plugins allow-plugins.pestphp/pest-plugin true
RUN composer install
# /etc/init.d/apache2 start
tail -f /dev/null