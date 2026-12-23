<?php

namespace App\Controller;

use App\Entity\Event;
use App\Entity\Review;
use App\Entity\User;
use App\Enum\ReservationStatus;
use App\Form\ReviewType;
use App\Repository\ReservationRepository;
use App\Repository\ReviewRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class ReviewController extends AbstractController
{
    #[Route('/event/{id}/review', name: 'app_review_add', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function add(
        Event $event,
        Request $request,
        EntityManagerInterface $em,
        ReservationRepository $reservations,
        ReviewRepository $reviews,
    ): Response {
        /** @var User $user */
        $user = $this->getUser();
        $back = $this->redirectToRoute('app_event_show', ['id' => $event->getId(), '_fragment' => 'avis']);

        if ($event->getStartDate() > new \DateTimeImmutable()) {
            $this->addFlash('danger', 'Vous pourrez noter cet événement une fois commencé.');

            return $back;
        }
        if (!$reservations->count(['user' => $user, 'event' => $event, 'status' => ReservationStatus::Confirmed])) {
            $this->addFlash('danger', 'Seuls les participants (réservation confirmée) peuvent donner un avis.');

            return $back;
        }
        if ($reviews->count(['user' => $user, 'event' => $event])) {
            $this->addFlash('danger', 'Vous avez déjà noté cet événement.');

            return $back;
        }

        $review = new Review();
        $review->setUser($user)->setEvent($event);
        $form = $this->createForm(ReviewType::class, $review);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($review);
            $em->flush();
            $this->addFlash('success', 'Merci pour votre avis !');
        } else {
            foreach ($form->getErrors(true) as $error) {
                $this->addFlash('danger', $error->getMessage());
            }
        }

        return $back;
    }

    #[Route('/review/{id}/delete', name: 'app_review_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Review $review, Request $request, EntityManagerInterface $em): Response
    {
        if ($review->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $eventId = $review->getEvent()->getId();
        if ($this->isCsrfTokenValid('reviewdel' . $review->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($review);
            $em->flush();
            $this->addFlash('success', 'Votre avis a été supprimé.');
        }

        return $this->redirectToRoute('app_event_show', ['id' => $eventId, '_fragment' => 'avis']);
    }
}
