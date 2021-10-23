#!/bin/bash
cd /srv/paulina-client
touch storage/logs/laravel.log
touch storage/logs/resource.log

sudo chgrp -R www-data storage bootstrap/cache
sudo chmod -R ug+rwx storage bootstrap/cache

#ln -s ../../paulina-client-ui/build/index.html public/index.html
#ln -s ../../paulina-client-ui/build/static public/static
#ln -s ../../paulina-client-ui/build/manifest.json public/manifest.json

cp env.production .env
php artisan key:generate
rm -rf vendor
php artisan cache:clear
php artisan config:clear
php artisan route:clear
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
rm phpunit.xml
rm appspec.yml
rm readme.md

# This variable is inserted by AWS code deploy
#if [ "$DEPLOYMENT_GROUP_NAME" == "staging" ]
#then
#	mv .env.mobile.staging .env
#	cp scripts/nginx/sites/* /etc/nginx/sites-enabled/
#	mkdir /etc/nginx/conf.d
#	cp scripts/nginx/conf.d/* /etc/nginx/conf.d/
#else
#	mv .env.mobile.dist .env
#fi
