FROM php:8.3-cli AS test

WORKDIR /app

COPY src/ ./src/
COPY tests/ ./tests/

RUN find src tests -name '*.php' -print0 \
    | xargs -0 -n1 php -l

RUN php tests/run_tests.php


FROM php:8.3-apache AS runtime

COPY src/ /var/www/html/

RUN a2enmod rewrite \
    && chown -R www-data:www-data /var/www/html

EXPOSE 80
