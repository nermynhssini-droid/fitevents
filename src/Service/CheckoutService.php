<?php

namespace App\Service;

use App\Entity\Payment;
use App\Entity\Reservation;
use App\Entity\User;
use App\Enum\PaymentStatus;
use App\Enum\ReservationStatus;
use Doctrine\ORM\EntityManagerInterface;

class CheckoutService
{
    public const METHODS = [
        'Carte bancaire' => 'card',
        'Espèces sur place' => 'cash',
        'Virement' => 'transfer',
    ];

    public function __construct(
        private EntityManagerInterface $em,
        private CartService $cart,
        private PromotionService $promotions,
    ) {
    }

    /**
     * @return Reservation[]
     * @throws \RuntimeException si un événement n'a plus assez de places
     */
    public function checkout(User $user, string $method): array
    {
        $items = $this->cart->getItems();
        if (!$items) {
            throw new \RuntimeException('Votre panier est vide.');
        }

        $reservations = [];
        $promo = $this->promotions->getCurrent();

        $this->em->wrapInTransaction(function () use ($items, $user, $method, &$reservations, &$promo) {
            if ($promo) {
                // relecture verrouillée : évite de dépasser le nombre max d'utilisations
                $this->em->refresh($promo, \Doctrine\DBAL\LockMode::PESSIMISTIC_WRITE);
                if ($reason = $promo->getInvalidReason()) {
                    throw new \RuntimeException($reason);
                }
                $promo->incrementUsedCount();
            }

            foreach ($items as $item) {
                $event = $item['event'];
                $qty = $item['qty'];

                // On relit l'événement en le verrouillant : évite que deux clients prennent la même place
                $this->em->refresh($event, \Doctrine\DBAL\LockMode::PESSIMISTIC_WRITE);

                if ($event->getStartDate() < new \DateTimeImmutable()) {
                    throw new \RuntimeException(sprintf('« %s » est déjà passé.', $event->getTitle()));
                }
                if ($event->getNbPlaces() < $qty) {
                    throw new \RuntimeException(sprintf(
                        'Plus assez de places pour « %s » (il reste %d place(s)).',
                        $event->getTitle(),
                        $event->getNbPlaces()
                    ));
                }

                $total = $this->promotions->discountedAmount($event->getPrice() * $qty, $promo);

                $reservation = new Reservation();
                $reservation->setUser($user);
                $reservation->setEvent($event);
                $reservation->setNbPlaces($qty);
                $reservation->setTotal($total);
                $reservation->setStatus(ReservationStatus::Confirmed);
                $reservation->setCreatedAt(new \DateTimeImmutable());

                $payment = new Payment();
                $payment->setReservation($reservation);
                $payment->setAmount($total);
                $payment->setMethod($method);
                $payment->setStatus(PaymentStatus::Paid);
                $payment->setPaidAt(new \DateTimeImmutable());

                $event->setNbPlaces($event->getNbPlaces() - $qty);

                $this->em->persist($reservation);
                $this->em->persist($payment);

                $reservations[] = $reservation;
            }
        });

        $this->cart->clear();
        $this->promotions->clear();

        return $reservations;
    }
}
