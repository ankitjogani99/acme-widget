<?php

declare(strict_types=1);

namespace App\Domain\Offer;

use App\Domain\Money;

interface Offer {
    /**
     * @param array<string,int> $quantities
     * @param callable(string):\App\Domain\Product $productByCode
     */
    public function discount(array $quantities, callable $productByCode): Money;
}
