<?php

namespace App\Controller\Admin;

use App\Repository\EventRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DashboardController extends AbstractController
{
    #[Route('/admin', name: 'admin_dashboard')]
    public function index(EventRepository $events, UserRepository $users): Response
    {
        return $this->render('admin/dashboard/index.html.twig', [
            'nbEvents' => $events->count([]),
            'nbUsers' => $users->count([]),
            'nbBlocked' => $users->count(['isBlocked' => true]),
            'nbUpcoming' => (int) $events->createQueryBuilder('e')
                ->select('COUNT(e.id)')
                ->where('e.startDate >= :now')
                ->setParameter('now', new \DateTimeImmutable())
                ->getQuery()
                ->getSingleScalarResult(),
        ]);
    }
}