#!/bin/sh
set -e
cd /var/www/html

# Fail fast instead of generating a throwaway key per boot (which would
# invalidate every session/cookie on each restart).
if [ -z "${APP_KEY:-}" ]; then
    echo "ERROR: APP_KEY environment variable is not set. Set a fixed APP_KEY in Render." >&2
    exit 1
fi

# Render provides $PORT (default 10000); point Apache at it.
PORT="${PORT:-10000}"
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:.*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Run as www-data so cache/log files stay writable by Apache.
# Single free instance: migrations run once here, never concurrently.
runuser -u www-data -- php artisan migrate --force
runuser -u www-data -- php artisan optimize

exec apache2-foreground
