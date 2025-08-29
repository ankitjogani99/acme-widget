# Acme Widget Co — Basket

## Run (host)

```bash
composer install
composer test
php bin/basket.php B01 G01
php bin/basket.php R01 R01
php bin/basket.php R01 G01
php bin/basket.php B01 B01 R01 R01 R01
```

## Run (Docker)

```bash
docker compose up --build --abort-on-container-exit
```