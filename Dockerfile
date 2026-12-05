# ExamRankers website: PHP 8.3 + Apache (uses the folder's .htaccess).
#
# Build and run locally:
#   docker build -t examrankersweb .
#   docker run -p 3000:3000 examrankersweb          → http://localhost:3000
#
# Settings (environment variables, read by index.php):
#   API_URL    API server for blog posts and forms (default: the DigitalOcean API)
#   SITE_URL   canonical address, eg. https://examrankers.com (default: from the request)
#   SITE_HOST  institute whose blog posts are shown (default: examrankers.com)
#   APP_DEBUG  1 shows PHP errors on the page (never in production)
#   PORT       port Apache listens on (default 3000; DigitalOcean App Platform sets it)

FROM php:8.3-apache

# Production php.ini, opcache for speed.
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
 && docker-php-ext-install opcache \
 && { \
      echo 'opcache.enable=1'; \
      echo 'opcache.memory_consumption=64'; \
      echo 'opcache.max_accelerated_files=4000'; \
      echo 'opcache.validate_timestamps=0'; \
      echo 'expose_php=Off'; \
    } > "$PHP_INI_DIR/conf.d/examrankers.ini"

# Apache: .htaccess allowed (routing), rewrite/caching/compression modules,
# listen on $PORT, no version in headers.
ENV PORT=3000
RUN a2enmod rewrite expires deflate headers \
 && sed -ri 's!AllowOverride None!AllowOverride All!g' /etc/apache2/apache2.conf \
 && sed -ri 's!^Listen 80$!Listen ${PORT}!' /etc/apache2/ports.conf \
 && sed -ri 's!<VirtualHost \*:80>!<VirtualHost *:${PORT}>!' /etc/apache2/sites-available/000-default.conf \
 && { \
      echo 'ServerName localhost'; \
      echo 'ServerTokens Prod'; \
      echo 'ServerSignature Off'; \
    } > /etc/apache2/conf-available/examrankers.conf \
 && a2enconf examrankers

COPY --chown=www-data:www-data . /var/www/html/

EXPOSE 3000

HEALTHCHECK --interval=30s --timeout=5s --start-period=10s --retries=3 \
  CMD php -r 'exit(@file_get_contents("http://127.0.0.1:" . getenv("PORT") . "/robots.txt") === false ? 1 : 0);'
