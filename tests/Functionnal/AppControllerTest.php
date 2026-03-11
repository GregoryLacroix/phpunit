<?php

namespace App\Tests\Functionnal;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class AppControllerTest extends WebTestCase
{
    public function testHomePage(): void
    {
        // Démarre Symfony 
        // static::createClient() set à créer un navigateur HTTP simulé pour tester notre application Symfony
        // Autrement dit, PHPUnit va utiliser ce client pour envoyer des requetes HTTP à notre application Symfony, comme le ferait un vrai navigateur
        $client = static::createClient();

        // Sert à envoyer une requete HTTP simulé vers note application Symfony
        $crawler = $client->request('GET', '/');

        // Vérifie que la page répond correctement
        // assertion : proposition que l'on avance et que l'on soutient comme vraie
        // assert : affirmer
        $this->assertResponseIsSuccessful();

        // Vérifie si le body existe
        $this->assertSelectorExists('body');

        $this->assertSelectorTextContains('h1', 'Bienvenue');
    }

    // Exo : Réaliser le même procéder avec les routes /shop, /contact, /shop. et lancer les tests

    public function testShopPage(): void
    {

        $client = static::createClient();
        $crawler = $client->request('GET', '/shop');

        $this->assertResponseIsSuccessful();

        $this->assertSelectorExists('body');
        $this->assertSelectorTextContains('h1', 'Boutique');
    }

    public function testContactPage(): void
    {

        $client = static::createClient();
        $crawler = $client->request('GET', '/contact');

        $this->assertResponseIsSuccessful();

        $this->assertSelectorExists('body');
        $this->assertSelectorTextContains('h1', 'Contactez nous');
    }

    public function testInfosPage(): void
    {

        $client = static::createClient();
        $crawler = $client->request('GET', '/quisommesnous');

        $this->assertResponseIsSuccessful();

        $this->assertSelectorExists('body');
        $this->assertSelectorTextContains('h1', 'Qui sommes nous ?');
    }
}
