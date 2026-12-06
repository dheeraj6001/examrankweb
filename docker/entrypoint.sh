#!/bin/sh
set -e
export PORT="${PORT:-3000}"
sed "s/\${PORT}/${PORT}/g" /etc/nginx/nginx.conf.template > /tmp/nginx.conf
php-fpm -D
exec nginx -c /tmp/nginx.conf -g 'daemon off;'
