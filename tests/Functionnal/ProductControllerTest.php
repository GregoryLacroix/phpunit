<?php 

namespace App\Tests\Functionnal;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ProductControllerTest extends WebTestCase
{
    public function testProductPage(): void 
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/product/FD12IJ');

        $this->assertResponseIsSuccessful();

        $this->assertSelectorTextContains('h1', 'Clé USB');
        $this->assertSelectorTextContains('.category', 'Informatique');
        $this->assertSelectorTextContains('.price', 29.99);
        $this->assertSelectorTextContains('.stock', 45);
    }   
}