<?php

namespace App\Controller;

use App\Repository\EventRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(EventRepository $repo): Response
    {
        $events = $repo->createQueryBuilder('e')
            ->where('e.startDate >= :now')
            ->setParameter('now', new \DateTimeImmutable())
            ->orderBy('e.startDate', 'ASC')
            ->setMaxResults(6)
            ->getQuery()
            ->getResult();

        return $this->render('home/index.html.twig', ['events' => $events]);
    }
}