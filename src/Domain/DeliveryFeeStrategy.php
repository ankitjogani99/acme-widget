<?php

declare(strict_types=1);

namespace App\Domain;

interface DeliveryFeeStrategy {
    public function feeFor(Money $subtotal): Money;
}
