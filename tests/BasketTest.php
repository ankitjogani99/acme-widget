<?php

declare(strict_types=1);

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Domain\{Catalogue, Product, Money, DeliveryRules, Basket};
use App\Domain\Offer\RedWidgetSecondHalfPrice;

final class BasketTest extends TestCase {
    private function basket(): Basket {
        $catalogue = new Catalogue([
            new Product('R01', 'Red Widget', Money::fromFloat(32.95)),
            new Product('G01', 'Green Widget', Money::fromFloat(24.95)),
            new Product('B01', 'Blue Widget', Money::fromFloat(7.95)),
        ]);
        return new Basket($catalogue, new DeliveryRules(), [new RedWidgetSecondHalfPrice()]);
    }

    public function testExampleBaskets(): void {
        // B01, G01 => $37.85
        $b1 = $this->basket();
        $b1->add('B01');
        $b1->add('G01');
        $this->assertSame('37.85', (string) $b1->total());

        // R01, R01 => $54.37
        $b2 = $this->basket();
        $b2->add('R01');
        $b2->add('R01');
        $this->assertSame('54.37', (string) $b2->total());

        // R01, G01 => $60.85
        $b3 = $this->basket();
        $b3->add('R01');
        $b3->add('G01');
        $this->assertSame('60.85', (string) $b3->total());

        // B01, B01, R01, R01, R01 => $98.27
        $b4 = $this->basket();
        $b4->add('B01');
        $b4->add('B01');
        $b4->add('R01');
        $b4->add('R01');
        $b4->add('R01');
        $this->assertSame('98.27', (string) $b4->total());
    }
}
