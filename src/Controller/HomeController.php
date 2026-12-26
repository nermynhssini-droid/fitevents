<?php

namespace App\Controller;

use App\Repository\CategoryRepository;
use App\Repository\CoachRepository;
use App\Repository\EventRepository;
use App\Repository\LocationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(
        Request $request,
        EventRepository $repo,
        CategoryRepository $categoryRepository,
        LocationRepository $locationRepository,
        CoachRepository $coachRepository
    ): Response {

        // Récupérer les filtres
        $categoryId = $request->query->get('category');
        $city = $request->query->get('city');

        // Récupérer les prochains événements
        $qb = $repo->createQueryBuilder('e')
            ->leftJoin('e.category', 'c')
            ->leftJoin('e.location', 'l')
            ->where('e.startDate >= :now')
            ->setParameter('now', new \DateTimeImmutable())
            ->orderBy('e.startDate', 'ASC');

        // Filtrer par catégorie
        if (is_string($categoryId) && ctype_digit($categoryId) && $categoryId !== '') {
            $qb->andWhere('c.id = :category')
                ->setParameter('category', (int) $categoryId);
        }

        // Filtrer par ville
        if (is_string($city) && $city !== '') {
            $qb->andWhere('l.city = :city')
                ->setParameter('city', $city);
        }

        $events = $qb
            ->setMaxResults(9)
            ->getQuery()
            ->getResult();

        $pastEventsQuery = $repo->createQueryBuilder('e')
            ->leftJoin('e.category', 'pastCategory')
            ->leftJoin('e.location', 'pastLocation')
            ->where('e.endDate < :now')
            ->setParameter('now', new \DateTimeImmutable())
            ->orderBy('e.endDate', 'DESC');

        if (is_string($categoryId) && ctype_digit($categoryId) && $categoryId !== '') {
            $pastEventsQuery->andWhere('pastCategory.id = :category')
                ->setParameter('category', (int) $categoryId);
        }

        if (is_string($city) && $city !== '') {
            $pastEventsQuery->andWhere('pastLocation.city = :city')
                ->setParameter('city', $city);
        }

        $pastEvents = $pastEventsQuery
            ->setMaxResults(3)
            ->getQuery()
            ->getResult();

        // Récupérer les catégories
        $categories = $categoryRepository->findBy([], ['name' => 'ASC']);

        // Récupérer les villes sans doublons
        $cities = $locationRepository->createQueryBuilder('l')
            ->select('DISTINCT l.city AS city')
            ->orderBy('l.city', 'ASC')
            ->getQuery()
            ->getScalarResult();

        return $this->render('home/index.html.twig', [
            'events' => $events,
            'pastEvents' => $pastEvents,
            'categories' => $categories,
            'cities' => $cities,
            'coaches' => $coachRepository->findBy([], ['firstName' => 'ASC']),
            'selectedCategory' => $categoryId,
            'selectedCity' => $city,
        ]);
    }
}
