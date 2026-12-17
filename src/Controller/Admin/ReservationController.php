<?php

namespace App\Controller\Admin;

use App\Entity\Reservation;
use App\Enum\PaymentStatus;
use App\Enum\ReservationStatus;
use App\Repository\PaymentRepository;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
final class ReservationController extends AbstractController
{
    #[Route('/admin/reservation', name: 'admin_reservation_index', methods: ['GET'])]
    public function index(Request $request, ReservationRepository $repo): Response
    {
        $status = ReservationStatus::tryFrom($request->query->getString('status'));

        $qb = $repo->createQueryBuilder('r')
            ->join('r.user', 'u')->addSelect('u')
            ->join('r.event', 'e')->addSelect('e')
            ->orderBy('r.createdAt', 'DESC');

        if ($status) {
            $qb->where('r.status = :s')->setParameter('s', $status);
        }

        return $this->render('admin/reservation/index.html.twig', [
            'reservations' => $qb->getQuery()->getResult(),
            'statuses' => ReservationStatus::cases(),
            'current' => $status,
        ]);
    }

    #[Route('/admin/reservation/{id}/status', name: 'admin_reservation_status', methods: ['POST'])]
    public function changeStatus(Reservation $reservation, Request $request, EntityManagerInterface $em): Response
    {
        $new = ReservationStatus::tryFrom($request->getPayload()->getString('status'));

        if ($new && $this->isCsrfTokenValid('rstatus' . $reservation->getId(), $request->getPayload()->getString('_token'))) {
            $old = $reservation->getStatus();
            $event = $reservation->getEvent();

            // Garder nbPlaces cohérent
            if ($old !== ReservationStatus::Cancelled && $new === ReservationStatus::Cancelled) {
                $event->setNbPlaces(min($event->getNbPlaces() + $reservation->getNbPlaces(), (int) ($event->getCapacity() ?? PHP_INT_MAX)));
                $reservation->getPayment()?->setStatus(PaymentStatus::Refunded);
            } elseif ($old === ReservationStatus::Cancelled && $new !== ReservationStatus::Cancelled) {
                if ($event->getNbPlaces() < $reservation->getNbPlaces()) {
                    $this->addFlash('danger', 'Plus assez de places pour réactiver cette réservation.');

                    return $this->redirectToRoute('admin_reservation_index');
                }
                $event->setNbPlaces($event->getNbPlaces() - $reservation->getNbPlaces());
                $reservation->getPayment()?->setStatus(PaymentStatus::Paid);
            }

            $reservation->setStatus($new);
            $em->flush();
            $this->addFlash('success', 'Statut mis à jour.');
        }

        return $this->redirectToRoute('admin_reservation_index');
    }

    #[Route('/admin/reservation/{id}/delete', name: 'admin_reservation_delete', methods: ['POST'])]
    public function delete(Reservation $reservation, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('rdelete' . $reservation->getId(), $request->getPayload()->getString('_token'))) {
            if ($reservation->getStatus() !== ReservationStatus::Cancelled) {
                $event = $reservation->getEvent();
                $event->setNbPlaces(min($event->getNbPlaces() + $reservation->getNbPlaces(), (int) ($event->getCapacity() ?? PHP_INT_MAX)));
            }
            $em->remove($reservation);
            $em->flush();
            $this->addFlash('success', 'Réservation supprimée.');
        }

        return $this->redirectToRoute('admin_reservation_index');
    }

    #[Route('/admin/payment', name: 'admin_payment_index', methods: ['GET'])]
    public function payments(PaymentRepository $repo): Response
    {
        return $this->render('admin/payment/index.html.twig', [
            'payments' => $repo->findBy([], ['paidAt' => 'DESC']),
        ]);
    }
}