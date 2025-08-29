<?php

declare(strict_types=1);

namespace App\Domain;

use App\Domain\Offer\Offer;

class Basket {
    /**
     * @var array<string,int> Map of product code to quantity.
     */
    private array $quantities = [];

    /**
     * Basket constructor.
     *
     * @param Catalogue             $catalogue
     * @param DeliveryFeeStrategy   $delivery
     * @param list<Offer>           $offers
     */
    public function __construct(
        private Catalogue $catalogue,
        private DeliveryFeeStrategy $delivery,
        private array $offers = []
    ) {
    }

    /**
     * Add a product to the basket by its code.
     *
     * @param string $code
     * @return void
     *
     * @throws \InvalidArgumentException If the product code is invalid.
     */
    public function add(string $code): void {
        $this->catalogue->get($code); // validate
        $this->quantities[$code] = ($this->quantities[$code] ?? 0) + 1;
    }

    /**
     * Calculate the total cost of the basket including
     * discounts and delivery fee.
     *
     * @return Money
     */
    public function total(): Money {
        $subtotal    = $this->subtotal();
        $discount    = $this->discount();
        $afterOffers = $subtotal->minus($discount);
        $deliveryFee = $this->delivery->feeFor($afterOffers);

        return $afterOffers->plus($deliveryFee);
    }

    /**
     * Calculate the subtotal (before discounts and delivery).
     *
     * @return Money
     */
    private function subtotal(): Money {
        $sum = Money::zero();
        foreach ($this->quantities as $code => $qty) {
            $price = $this->catalogue->get($code)->price();
            $sum   = $sum->plus($price->times($qty));
        }
        return $sum;
    }

    /**
     * Calculate the total discount by applying all offers.
     *
     * @return Money
     */
    private function discount(): Money {
        $totalDiscount = Money::zero();

        /** @var callable(string): Product $productLookup */
        $productLookup = fn(string $code): Product => $this->catalogue->get($code);

        foreach ($this->offers as $offer) {
            $offerDiscount = $offer->discount($this->quantities, $productLookup);
            $totalDiscount = $totalDiscount->plus($offerDiscount);
        }

        return $totalDiscount;
    }
}
