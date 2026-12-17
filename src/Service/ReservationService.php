<?php

namespace App\Service;

use App\Entity\Reservation;
use App\Enum\PaymentStatus;
use App\Enum\ReservationStatus;
use Doctrine\ORM\EntityManagerInterface;

class ReservationService
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function cancel(Reservation $reservation): void
    {
        if ($reservation->getStatus() === ReservationStatus::Cancelled) {
            throw new \RuntimeException('Cette réservation est déjà annulée.');
        }
        if ($reservation->getEvent()->getStartDate() <= new \DateTimeImmutable()) {
            throw new \RuntimeException('Impossible d\'annuler : l\'événement a déjà commencé.');
        }

        $this->em->wrapInTransaction(function () use ($reservation) {
            $event = $reservation->getEvent();
            $event->setNbPlaces(min(
                $event->getNbPlaces() + $reservation->getNbPlaces(),
                (int) ($event->getCapacity() ?? PHP_INT_MAX)
            ));

            $reservation->setStatus(ReservationStatus::Cancelled);

            if ($payment = $reservation->getPayment()) {
                $payment->setStatus(PaymentStatus::Refunded);
            }
        });
    }
}