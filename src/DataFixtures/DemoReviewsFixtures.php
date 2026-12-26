<?php

namespace App\DataFixtures;

use App\Entity\Event;
use App\Entity\Payment;
use App\Entity\Reservation;
use App\Entity\Review;
use App\Entity\User;
use App\Enum\PaymentStatus;
use App\Enum\ReservationStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class DemoReviewsFixtures extends Fixture implements DependentFixtureInterface
{
    public function getDependencies(): array
    {
        return [EventFixtures::class, DemoCustomersFixtures::class];
    }

    public function load(ObjectManager $manager): void
    {
        $participations = [
            [
                'event' => 'event_finished_run',
                'paymentMethods' => ['amira' => 'card', 'youssef' => 'transfer', 'lina' => 'cash'],
                'customers' => [
                    'amira' => [5, "Une super ambiance et un parcours agréable. L'organisation était claire du début à la fin."],
                    'youssef' => [4, 'Belle course, accessible aussi aux marcheurs. Je reviendrai pour la prochaine édition.'],
                    'lina' => null,
                ],
            ],
            [
                'event' => 'event_finished_yoga',
                'paymentMethods' => ['youssef' => 'card', 'sami' => 'cash', 'lina' => 'transfer'],
                'customers' => [
                    'youssef' => [5, 'Un très beau moment de détente face à la mer. La séance était adaptée à tous les niveaux.'],
                    'sami' => [5, "Une coach attentive et une ambiance apaisante. J'ai beaucoup apprécié cette découverte."],
                    'lina' => null,
                ],
            ],
        ];

        foreach ($participations as $participation) {
            $event = $this->getReference($participation['event'], Event::class);

            foreach ($participation['customers'] as $customerKey => $reviewData) {
                $user = $this->getReference('demo_customer_' . $customerKey, User::class);
                $reservation = (new Reservation())
                    ->setUser($user)
                    ->setEvent($event)
                    ->setNbPlaces(1)
                    ->setStatus(ReservationStatus::Confirmed)
                    ->setCreatedAt($event->getStartDate()->modify('-1 month'))
                    ->setTotal($event->getPrice());
                $manager->persist($reservation);

                $payment = (new Payment())
                    ->setAmount($reservation->getTotal())
                    ->setMethod($participation['paymentMethods'][$customerKey])
                    ->setStatus(PaymentStatus::Paid)
                    ->setPaidAt($reservation->getCreatedAt());
                $reservation->setPayment($payment);
                $manager->persist($payment);

                if ($reviewData !== null) {
                    [$rating, $comment] = $reviewData;
                    $review = (new Review())
                        ->setUser($user)
                        ->setEvent($event)
                        ->setRating($rating)
                        ->setComment($comment)
                        ->setCreatedAt($event->getStartDate()->modify('+1 day'));
                    $manager->persist($review);
                }
            }
        }

        $manager->flush();
    }
}
