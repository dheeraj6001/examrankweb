# ExamRankers website: PHP 8.3 (FPM) + nginx. Works on any domain: nginx accepts every
# Host name and the app builds its links from the request (HTTPS is detected from the
# X-Forwarded-Proto header set by a proxy / load balancer).
#
# Build and run locally:
#   docker build -t examrankersweb .
#   docker run -p 3000:3000 examrankersweb          -> http://localhost:3000
#
# Settings (environment variables):
#   API_URL    API server for blog posts and forms (default: the DigitalOcean API)
#   SITE_URL   canonical address, eg. https://examrankers.com (default: from the request)
#   SITE_HOST  institute whose blog posts are shown (default: examrankers.com)
#   CI_ENV     development | testing | production (default production)
#   PORT       port nginx listens on (default 3000; DigitalOcean App Platform sets it)

FROM php:8.3-fpm-alpine

RUN apk add --no-cache nginx \
 && docker-php-ext-install opcache \
 && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
 && { \
      echo 'opcache.enable=1'; \
      echo 'opcache.memory_consumption=64'; \
      echo 'opcache.max_accelerated_files=4000'; \
      echo 'opcache.validate_timestamps=0'; \
      echo 'expose_php=Off'; \
    } > "$PHP_INI_DIR/conf.d/examrankers.ini" \
 && { \
      echo '[www]'; \
      echo 'listen = 127.0.0.1:9000'; \
      echo 'clear_env = no'; \
    } > /usr/local/etc/php-fpm.d/zz-examrankers.conf

ENV PORT=3000 CI_ENV=production

COPY docker/nginx.conf /etc/nginx/nginx.conf.template
COPY docker/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

COPY --chown=www-data:www-data . /var/www/html/

EXPOSE 3000

HEALTHCHECK --interval=30s --timeout=5s --start-period=10s --retries=3 \
  CMD wget -q -O /dev/null "http://127.0.0.1:${PORT}/robots.txt" || exit 1

CMD ["/entrypoint.sh"]
