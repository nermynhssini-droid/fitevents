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
            if ($event->getNbPlaces() === null) {
    $event->setNbPlaces($event->getCapacity());
}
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

        #[Route('/{id}/image/remove', name: 'admin_event_remove_image', methods: ['POST'])]
    public function removeImage(Event $event, Request $request, EntityManagerInterface $em): Response
    {
        $image = $request->getPayload()->getString('image');

        if ($this->isCsrfTokenValid('rmimg' . $event->getId(), $request->getPayload()->getString('_token'))
            && in_array($image, $event->getImages(), true)
        ) {
            $event->removeImage($image);
            $em->flush();
            @unlink($this->getParameter('events_directory') . '/' . $image);
            $this->addFlash('success', 'Image supprimée.');
        }

        return $this->redirectToRoute('admin_event_edit', ['id' => $event->getId()]);
    }

    #[Route('/{id}/delete', name: 'admin_event_delete', methods: ['POST'])]
    public function delete(Event $event, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $event->getId(), $request->getPayload()->getString('_token'))) {
            foreach ($event->getImages() as $img) {
                @unlink($this->getParameter('events_directory') . '/' . $img);
            }
            $em->remove($event);
            $em->flush();
            $this->addFlash('success', 'Événement supprimé.');
        }

        return $this->redirectToRoute('admin_event_index');
    }

   private function handleUpload(FormInterface $form, Event $event, SluggerInterface $slugger): void
{
    $files = $form->get('imageFiles')->getData() ?? [];
    foreach ($files as $file) {
        $name = $slugger->slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
            . '-' . uniqid() . '.' . $file->guessExtension();
        $file->move($this->getParameter('events_directory'), $name);
        $event->addImage($name);
    }
}
}