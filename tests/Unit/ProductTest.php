<?php

namespace App\Tests\Unit;

use App\Entity\Product;
use PHPUnit\Framework\TestCase;

class ProductTest extends TestCase
{
    public function testProductProperties(): void
    {
        $product = new Product();
        $product->setName('Clavier');
        $product->setReference('REF1245');
        $product->setCategory('Informatique');
        $product->setPrice(79.99);
        $product->setStock(10);

        // Vérifier les getteurs
        $this->assertSame('Clavier', $product->getName());
        $this->assertSame('REF1245', $product->getReference());
        $this->assertSame('Informatique', $product->getCategory());
        $this->assertSame(79.99, $product->getPrice());
        $this->assertSame(10, $product->getStock());

        // Vérifier la méthode isInStock
        $this->assertTrue($product->isInStock());
    }

    public function testApplyDiscount(): void
    {
        $product = new Product();
        $product->setName('Clé USB');
        $product->setReference('REF5689');
        $product->setCategory('Informatique');
        $product->setPrice(100);
        $product->setStock(5);

        $product->applyDiscount(10); // 10% de réduction
        $this->assertEquals(90, $product->getPrice());
    }
}
