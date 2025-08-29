<?php

declare(strict_types=1);

namespace App\Domain;

final class Catalogue {
    /**
     * @var array<string, Product>
     */
    private array $byCode = [];

    /**
     * Catalogue constructor.
     *
     * @param list<Product>
     */
    public function __construct(array $products) {
        foreach ($products as $p) {
            $this->byCode[$p->code()] = $p;
        }
    }

    /**
     * Retrieve a product by its code.
     *
     * @param string $code
     * @return Product
     *
     * @throws \InvalidArgumentException If the product code is not found.
     */
    public function get(string $code): Product {
        if (!isset($this->byCode[$code])) {
            throw new \InvalidArgumentException("Unknown product code: {$code}");
        }
        return $this->byCode[$code];
    }

    /**
     * Check if the catalogue contains a product by code.
     *
     * @param string $code
     * @return bool
     */
    public function has(string $code): bool {
        return isset($this->byCode[$code]);
    }

    /**
     * Get all product codes in the catalogue.
     *
     * @return list<string>
     */
    public function codes(): array {
        return array_keys($this->byCode);
    }
}
