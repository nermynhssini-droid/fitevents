<?php

namespace App\Controller\Admin;

use App\Entity\Review;
use App\Repository\ReviewRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
final class ReviewController extends AbstractController
{
    #[Route('/admin/review', name: 'admin_review_index', methods: ['GET'])]
    public function index(Request $request, ReviewRepository $repo): Response
    {
        $rating = $request->query->getInt('rating');

        $qb = $repo->createQueryBuilder('v')
            ->join('v.user', 'u')->addSelect('u')
            ->join('v.event', 'e')->addSelect('e')
            ->orderBy('v.createdAt', 'DESC');

        if ($rating >= 1 && $rating <= 5) {
            $qb->where('v.rating = :r')->setParameter('r', $rating);
        } else {
            $rating = 0;
        }

        return $this->render('admin/review/index.html.twig', [
            'reviews' => $qb->getQuery()->getResult(),
            'current' => $rating,
        ]);
    }

    #[Route('/admin/review/{id}/delete', name: 'admin_review_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Review $review, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('reviewdel' . $review->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($review);
            $em->flush();
            $this->addFlash('success', 'Avis supprimé.');
        }

        return $this->redirectToRoute('admin_review_index');
    }
}
