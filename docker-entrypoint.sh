#!/bin/sh
set -e

cd /app

if [ ! -f .env ]; then
    cp .env.example .env
fi

if [ ! -f vendor/autoload.php ]; then
    echo "Installing dependencies..."
    composer install --no-interaction --prefer-dist \
        || composer update --no-interaction --prefer-dist
fi

if ! grep -q '^APP_KEY=base64' .env; then
    echo "Generating APP_KEY..."
    php artisan key:generate --force --no-interaction
fi

exec "$@"
