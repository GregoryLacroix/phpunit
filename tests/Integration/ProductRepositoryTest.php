<?php 

namespace App\Tests\Integration;

use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class ProductRepositoryTest extends KernelTestCase
{
    private ?EntityManagerInterface $entityManager = null;

    protected function setUp(): void
    {
        // bootKernel() : démarrer le coeur de Symfony pour pouvoir utiliser les ervices de l'application dans un test
        self::bootKernel();

        // On récupère le manager permettant d'executer des requetes en BDD (insert, select)
        $this->entityManager = static::getContainer()->get(EntityManagerInterface::class);
    }

    public function testPersistRetrieveProduct(): void
    {
        // On instancie un objet Product
        $product = new Product();
        $product->setName('Souris');
        $product->setReference('REF456');
        $product->setCategory('Informatique');
        $product->setPrice(39.99);
        $product->setStock(89);

        // Persiste en BDD
        $this->entityManager->persist($product);
        $this->entityManager->flush();

        // Récupére le produit depuis la base de données
        $repoProduct = $this->entityManager->getRepository(Product::class)->findOneBy(['reference' => 'REF456']);
        $this->assertSame('Souris', $repoProduct->getName());
        $this->assertEquals(39.99, $repoProduct->getPrice());

        /*  
            assertSame : vérifie se dux objets font référence à la même instance en mémoire. Elle teste sis les deux objets sont identiques en terme d'adresse mémoire.

            assertEquals : permet de comparer les valeurs de deux objerts.
        */
    }

    protected function tearDown(): void
    {
        // Laisse Symfony nettoyer le kernel
        parent::tearDown();

        // Ferme la connexion Doctrine pour éviter les entités en mémoire 
        $this->entityManager->close();

        // Supprime le référence pour repartir proper au prochain test 
        $this->entityManager = null;

        // Sans ça, les test d'intégration qui touchent la base de données peuvent polluer les test suivants et porduire des faux positifs ou des erreurs de mémoire
    }
}