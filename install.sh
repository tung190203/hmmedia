#!/bin/bash
# ------------------------------------------------------------------
# [Author] Title
# php-extensions: php-gd
# ------------------------------------------------------------------

php artisan ckfinder:download
php artisan vendor:publish --tag=ckfinder-assets --tag=ckfinder-config
php artisan vendor:publish --tag=ckfinder-views
php artisan vendor:publish --tag=ckfinder
mkdir -m 777 public/userfiles

# install js
npm install
npm run prod

# clear cache
php artisan optimize:clear
