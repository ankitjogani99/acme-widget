<?php

declare(strict_types=1);

namespace App\Domain;

class Money {
    /**
     * @var int Amount in cents.
     */
    public function __construct(private int $cents) {
    }

    /**
     * Create a Money instance from a float amount in dollars.
     *
     * @param float $amount
     * @return self
     */
    public static function fromFloat(float $amount): self {
        return new self((int) round($amount * 100, 0, PHP_ROUND_HALF_UP));
    }

    /**
     * Create a Money instance directly from cents.
     *
     * @param int $cents Amount in cents.
     * @return self
     */
    public static function fromCents(int $cents): self {
        return new self($cents);
    }

    /**
     * Create a Money instance representing zero value.
     *
     * @return self
     */
    public static function zero(): self {
        return new self(0);
    }

    /**
     * Add another Money amount.
     *
     * @param self $other
     * @return self
     */
    public function plus(self $other): self {
        return new self($this->cents + $other->cents);
    }

    /**
     * Subtract another Money amount.
     *
     * @param self $other
     * @return self
     */
    public function minus(self $other): self {
        return new self($this->cents - $other->cents);
    }

    /**
     * Multiply the amount by a scalar.
     *
     * @param int $multiplier
     * @return self
     */
    public function times(int $multiplier): self {
        return new self($this->cents * $multiplier);
    }

    /**
     * Divide the amount by a scalar.
     *
     * @param int $divisor The divisor (must be > 0).
     * @return self New Money instance with the quotient.
     *
     * @throws \InvalidArgumentException If divisor <= 0.
     */
    public function dividedBy(int $divisor): self {
        if ($divisor <= 0) {
            throw new \InvalidArgumentException('divisor must be > 0');
        }
        return new self((int) round($this->cents / $divisor, 0, PHP_ROUND_HALF_UP));
    }

    /**
     * Get the amount in cents.
     *
     * @return int
     */
    public function cents(): int {
        return $this->cents;
    }

    /**
     * String representation in standard currency format.
     *
     * @return string
     */
    public function __toString(): string {
        return number_format($this->cents / 100, 2, '.', '');
    }
}
