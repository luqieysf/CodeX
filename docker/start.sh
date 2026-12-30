#!/bin/sh
# "start.sh" runs the site and "start.sh live" runs the live updates.
set -e

# Makes the secret keys on the first start and keeps them with the shared files.
secret() {
    [ -s "storage/app/$1" ] || (umask 077 && php -r 'echo $argv[1].base64_encode(random_bytes(32));' -- "$2" > "storage/app/$1")
    cat "storage/app/$1"
}
APP_KEY=${APP_KEY:-$(secret app.key base64:)}
REVERB_APP_SECRET=${REVERB_APP_SECRET:-$(secret live.key '')}
export APP_KEY REVERB_APP_SECRET

if [ "$1" = "live" ]; then
    exec su -p -s /bin/sh www-data -c 'exec php artisan reverb:start --host=0.0.0.0 --port=8080'
fi

php artisan migrate --force
if [ "$DEMO" = "true" ]; then
    php artisan db:seed --force
fi
php artisan config:cache
php artisan route:cache
php artisan view:cache
chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
