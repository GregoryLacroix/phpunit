<?php

namespace App\Controller;

use App\Entity\Product;
use App\Form\ProductFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProductController extends AbstractController
{
    private $entityManager;
    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/product/new', name: 'app_product_new')]
    public function productForm(Request $request): Response
    {
        $product = new Product();
        $form = $this->createForm(ProductFormType::class, $product);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()){
            $this->entityManager->persist($product);
            $this->entityManager->flush();

            $this->addFlash('success', 'Le produit a été enregistré avec succés !');

            return $this->redirectToRoute('app_home');
        }

        return $this->render('product/form.html.twig', [
            'form' => $form
        ]);
    }

    #[Route('/product/{reference}', name: 'app_product_show')]
    public function show($reference): Response
    {
        // Simule la récupération d'un produit (dans la vraie vie, tu iras en BDD)
        $product = new Product('Clé USB', $reference, 'Informatique', 29.99, 45);
        // dump($product);

        return $this->render('product/index.html.twig', [
            'product' => $product
        ]);
    }

    
}
