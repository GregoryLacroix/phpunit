<?php 

namespace App\Tests\Functionnal;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ProductFormTest extends WebTestCase
{
    public function testSubmitProductForm(): void 
    {
        $client = static::createClient();

        // charge la page du formulaire
        $crawler = $client->request('GET', '/product/new');

        // Vérifie que la page fonctionne
        $this->assertResponseIsSuccessful();

        // Vérifie que le formulaire existe
        $this->assertSelectorExists('form');

        // Sélectionner le formulaire
        $form = $crawler->selectButton('Enregistrer')->form();

        // remplir les champs du formulaire 
        $form['product_form[name]'] = 'Clé USB';
        $form['product_form[reference]'] = 'REF5689';
        $form['product_form[category]'] = 'Informatique';
        $form['product_form[price]'] = 19.99;
        $form['product_form[stock]'] = 78;

        // Soummettre le formulaire
        $client->submit($form);

        // Vérifier la redirection 
        $this->assertResponseRedirects('/');

        // suivre la redirection
        $client->followRedirect();

        // Vérifier le message
        $this->assertSelectorTextContains('.flash-notice', 'Le produit a été enregistré avec succés !');
    }
}