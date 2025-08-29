<?php

declare(strict_types=1);

namespace App\Domain;

class DeliveryRules implements DeliveryFeeStrategy {
    private const TIER1_THRESHOLD = 5000; // $50.00
    private const TIER2_THRESHOLD = 9000; // $90.00
    private const TIER1_FEE       = 495;  // $4.95
    private const TIER2_FEE       = 295;  // $2.95

    /**
     * Calculate the delivery fee based on subtotal amount.
     *
     * @param Money $subtotal
     * @return Money
     */
    public function feeFor(Money $subtotal): Money {
        $c = $subtotal->cents();
        if ($c < self::TIER1_THRESHOLD) {
            return Money::fromCents(self::TIER1_FEE);
        }
        if ($c < self::TIER2_THRESHOLD) {
            return Money::fromCents(self::TIER2_FEE);
        }
        return Money::zero();
    }
}
