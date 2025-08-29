<?php

declare(strict_types=1);

namespace App\Domain;

/**
 * Represents a product in the catalogue.
 *
 * Each product has a unique code, a display name, and a price.
 */
class Product {
    /**
     * Product constructor.
     *
     * @param string $code
     * @param string $name
     * @param Money  $price
     */
    public function __construct(
        private string $code,
        private string $name,
        private Money $price
    ) {
    }

    /**
     * Get the product code.
     *
     * @return string
     */
    public function code(): string {
        return $this->code;
    }

    /**
     * Get the product name.
     *
     * @return string
     */
    public function name(): string {
        return $this->name;
    }

    /**
     * Get the product price.
     *
     * @return Money
     */
    public function price(): Money {
        return $this->price;
    }
}
