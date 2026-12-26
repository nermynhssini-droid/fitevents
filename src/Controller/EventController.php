<?php

namespace App\Controller;

use App\Entity\Event;
use App\Entity\User;
use App\Entity\Review;
use App\Enum\ReservationStatus;
use App\Form\ReviewType;
use App\Repository\ReservationRepository;
use App\Repository\ReviewRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EventController extends AbstractController
{
    #[Route('/event/{id}', name: 'app_event_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Event $event, ReservationRepository $reservations, ReviewRepository $reviews): Response
    {
        $user = $this->getUser();
        $reviewForm = null;
        $myReview = null;

        if ($user instanceof User) {
            $myReview = $reviews->findOneBy(['user' => $user, 'event' => $event]);
            $canReview = !$myReview
                && $event->getStartDate() <= new \DateTimeImmutable()
                && $reservations->count(['user' => $user, 'event' => $event, 'status' => ReservationStatus::Confirmed]) > 0;

            if ($canReview) {
                $reviewForm = $this->createForm(ReviewType::class, new Review(), [
                    'action' => $this->generateUrl('app_review_add', ['id' => $event->getId()]),
                ])->createView();
            }
        }

        return $this->render('event/show.html.twig', [
            'event' => $event,
            'reviewForm' => $reviewForm,
            'myReview' => $myReview,
        ]);
    }
}
