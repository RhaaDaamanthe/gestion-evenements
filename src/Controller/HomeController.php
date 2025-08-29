<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\EvenementRepository; // <- ajouter pour accéder aux événements

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')] // tu peux mettre '/' si tu veux que ce soit la page d'accueil
    public function index(EvenementRepository $evenementRepository): Response
    {
        // récupère les événements à venir
        $evenements = $evenementRepository->createQueryBuilder('e')
            ->where('e.date > :now')
            ->setParameter('now', new \DateTime())
            ->orderBy('e.date', 'ASC')
            ->getQuery()
            ->getResult();

        // passe les événements à Twig
        return $this->render('home/index.html.twig', [
            'evenements' => $evenements,
        ]);
    }
}
