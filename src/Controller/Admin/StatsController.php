<?php

namespace App\Controller\Admin;

use App\Service\StatsService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
final class StatsController extends AbstractController
{
    #[Route('/admin/stats', name: 'admin_stats', methods: ['GET'])]
    public function index(StatsService $stats): Response
    {
        return $this->render('admin/stats/index.html.twig', [
            'kpis' => $stats->kpis(),
            'topEvents' => $stats->topEvents(),
            'categories' => $stats->byCategory(),
            'coaches' => $stats->byCoach(),
            'months' => $stats->revenueByMonth(),
            'ratings' => $stats->ratingDistribution(),
        ]);
    }
}
