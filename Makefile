
.PHONY: install test stan quality docker-up

install:
    composer install

test:
    composer test

stan:
    composer stan

quality:
    composer quality

docker-up:
    docker compose up --build --abort-on-container-exit
