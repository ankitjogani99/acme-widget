<?php

declare(strict_types=1);

namespace App\Domain\Offer;

use App\Domain\Money;

final class RedWidgetSecondHalfPrice implements Offer {
    private const CODE = 'R01';

    public function discount(array $quantities, callable $productByCode): Money {
        $n = $quantities[self::CODE] ?? 0;
        if ($n < 2) {
            return Money::zero();
        }

        $pairs   = intdiv($n, 2);               // every second item is discounted
        $unit    = $productByCode(self::CODE)->price();
        $perPair = $unit->dividedBy(2);         // half price of one unit

        return $perPair->times($pairs);
    }
}
