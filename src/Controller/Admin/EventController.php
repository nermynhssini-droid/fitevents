<?php

namespace App\Controller\Admin;

use App\Entity\Event;
use App\Form\EventType;
use App\Repository\EventRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/admin/event')]
#[IsGranted('ROLE_ADMIN')]
final class EventController extends AbstractController
{
    #[Route('', name: 'admin_event_index', methods: ['GET'])]
    public function index(EventRepository $repo): Response
    {
        return $this->render('admin/event/index.html.twig', [
            'events' => $repo->findBy([], ['startDate' => 'DESC']),
        ]);
    }

    #[Route('/new', name: 'admin_event_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, SluggerInterface $slugger): Response
    {
        $event = new Event();
        $form = $this->createForm(EventType::class, $event);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $event->setCreatedAt(new \DateTimeImmutable());
            $this->handleUpload($form, $event, $slugger);
            $em->persist($event);
            $em->flush();
            $this->addFlash('success', 'Événement créé.');

            return $this->redirectToRoute('admin_event_index');
        }

        return $this->render('admin/event/form.html.twig', [
            'form' => $form, 'title' => 'Nouvel événement', 'event' => $event,
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_event_edit', methods: ['GET', 'POST'])]
    public function edit(Event $event, Request $request, EntityManagerInterface $em, SluggerInterface $slugger): Response
    {
        $form = $this->createForm(EventType::class, $event);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->handleUpload($form, $event, $slugger);
            $em->flush();
            $this->addFlash('success', 'Événement modifié.');

            return $this->redirectToRoute('admin_event_index');
        }

        return $this->render('admin/event/form.html.twig', [
            'form' => $form, 'title' => 'Modifier l\'événement', 'event' => $event,
        ]);
    }

    #[Route('/{id}/delete', name: 'admin_event_delete', methods: ['POST'])]
    public function delete(Event $event, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $event->getId(), $request->getPayload()->getString('_token'))) {
            if ($event->getImage()) {
                @unlink($this->getParameter('events_directory') . '/' . $event->getImage());
            }
            $em->remove($event);
            $em->flush();
            $this->addFlash('success', 'Événement supprimé.');
        }

        return $this->redirectToRoute('admin_event_index');
    }

    private function handleUpload(FormInterface $form, Event $event, SluggerInterface $slugger): void
    {
        $file = $form->get('imageFile')->getData();
        if (!$file) {
            return;
        }

        $name = $slugger->slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
            . '-' . uniqid() . '.' . $file->guessExtension();
        $file->move($this->getParameter('events_directory'), $name);

        if ($event->getImage()) {
            @unlink($this->getParameter('events_directory') . '/' . $event->getImage());
        }
        $event->setImage($name);
    }
}