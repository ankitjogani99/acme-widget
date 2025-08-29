#!/usr/bin/env php
<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Domain\{Catalogue, Product, Money, DeliveryRules, Basket};
use App\Domain\Offer\RedWidgetSecondHalfPrice;

// Build the catalogue
$catalogue = new Catalogue([
    new Product('R01', 'Red Widget',   Money::fromFloat(32.95)),
    new Product('G01', 'Green Widget', Money::fromFloat(24.95)),
    new Product('B01', 'Blue Widget',  Money::fromFloat(7.95)),
]);

$offers = [new RedWidgetSecondHalfPrice()];
$basket = new Basket($catalogue, new DeliveryRules(), $offers);

// Accept product codes from CLI
$codes = array_slice($argv, 1);

// No input? Show usage and valid codes.
if ($codes === []) {
    fwrite(STDERR, "Usage: php bin/basket.php <codes...>\n");
    fwrite(STDERR, "Valid codes: " . implode(', ', $catalogue->codes()) . "\n");
    exit(1);
}

foreach ($codes as $code) {
    if (!$catalogue->has($code)) {
        // Friendly console error instead of throwing exception
        fwrite(STDERR, "Unknown product code: {$code}\n");
        fwrite(STDERR, "Valid codes: " . implode(', ', $catalogue->codes()) . "\n");
        exit(1);
    }
    $basket->add($code);
}

echo "Total: $" . (string) $basket->total() . PHP_EOL;
