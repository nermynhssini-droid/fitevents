<?php

namespace App\Controller;

use App\Repository\ReservationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Entity\Reservation;
use App\Service\ReservationService;
use Symfony\Component\HttpFoundation\Request;

#[IsGranted('ROLE_USER')]
final class ReservationController extends AbstractController
{
    #[Route('/reservations', name: 'app_reservations', methods: ['GET'])]
    public function index(ReservationRepository $repo): Response
    {
        return $this->render('reservation/index.html.twig', [
            // uniquement MES réservations
            'reservations' => $repo->findBy(['user' => $this->getUser()], ['createdAt' => 'DESC']),
        ]);
    }
    #[Route('/reservations/{id}/cancel', name: 'app_reservation_cancel', requirements: ['id' => '\d+'], methods: ['POST'])]
public function cancel(Reservation $reservation, Request $request, ReservationService $service): Response
{
    // un client ne peut annuler que SES réservations
    if ($reservation->getUser() !== $this->getUser()) {
        throw $this->createAccessDeniedException();
    }

    if ($this->isCsrfTokenValid('cancel' . $reservation->getId(), $request->getPayload()->getString('_token'))) {
        try {
            $service->cancel($reservation);
            $this->addFlash('success', 'Réservation annulée, les places ont été libérées.');
        } catch (\RuntimeException $e) {
            $this->addFlash('danger', $e->getMessage());
        }
    }

    return $this->redirectToRoute('app_reservations');
}
}