<?php

namespace App\Controller\Admin;

use App\Entity\Coach;
use App\Form\CoachType;
use App\Repository\CoachRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/coach')]
#[IsGranted('ROLE_ADMIN')]
final class CoachController extends AbstractController
{
    #[Route('', name: 'admin_coach_index', methods: ['GET'])]
    public function index(CoachRepository $repo): Response
    {
        return $this->render('admin/coach/index.html.twig', [
            'coaches' => $repo->findBy([], ['lastName' => 'ASC', 'firstName' => 'ASC']),
        ]);
    }

    #[Route('/new', name: 'admin_coach_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $coach = new Coach();
        $form = $this->createForm(CoachType::class, $coach);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($coach);
            $em->flush();
            $this->addFlash('success', 'Coach créé.');

            return $this->redirectToRoute('admin_coach_index');
        }

        return $this->render('admin/_simple_form.html.twig', [
            'form' => $form, 'title' => 'Nouveau coach', 'back' => 'admin_coach_index',
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_coach_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Coach $coach, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(CoachType::class, $coach);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Coach modifié.');

            return $this->redirectToRoute('admin_coach_index');
        }

        return $this->render('admin/_simple_form.html.twig', [
            'form' => $form, 'title' => 'Modifier ' . $coach->getFullName(), 'back' => 'admin_coach_index',
        ]);
    }

    #[Route('/{id}/delete', name: 'admin_coach_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Coach $coach, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('coachdel' . $coach->getId(), $request->getPayload()->getString('_token'))) {
            // les événements du coach sont conservés (coach_id passe à NULL)
            $em->remove($coach);
            $em->flush();
            $this->addFlash('success', 'Coach supprimé.');
        }

        return $this->redirectToRoute('admin_coach_index');
    }
}
