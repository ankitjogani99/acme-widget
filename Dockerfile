FROM php:8.3-cli

RUN php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"  && php composer-setup.php --install-dir=/usr/local/bin --filename=composer  && rm composer-setup.php

WORKDIR /app
COPY . /app
RUN composer install --no-interaction

CMD ["/bin/sh"]