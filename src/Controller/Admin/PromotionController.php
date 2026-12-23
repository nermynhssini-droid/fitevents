<?php

namespace App\Controller\Admin;

use App\Entity\Promotion;
use App\Form\PromotionType;
use App\Repository\PromotionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/promotion')]
#[IsGranted('ROLE_ADMIN')]
final class PromotionController extends AbstractController
{
    #[Route('', name: 'admin_promotion_index', methods: ['GET'])]
    public function index(PromotionRepository $repo): Response
    {
        return $this->render('admin/promotion/index.html.twig', [
            'promotions' => $repo->findBy([], ['endDate' => 'DESC']),
            'now' => new \DateTimeImmutable(),
        ]);
    }

    #[Route('/new', name: 'admin_promotion_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $promo = new Promotion();
        $form = $this->createForm(PromotionType::class, $promo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($promo);
            $em->flush();
            $this->addFlash('success', 'Promotion créée.');

            return $this->redirectToRoute('admin_promotion_index');
        }

        return $this->render('admin/_simple_form.html.twig', [
            'form' => $form, 'title' => 'Nouvelle promotion', 'back' => 'admin_promotion_index',
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_promotion_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Promotion $promo, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(PromotionType::class, $promo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Promotion modifiée.');

            return $this->redirectToRoute('admin_promotion_index');
        }

        return $this->render('admin/_simple_form.html.twig', [
            'form' => $form, 'title' => 'Modifier ' . $promo->getCode(), 'back' => 'admin_promotion_index',
        ]);
    }

    #[Route('/{id}/toggle', name: 'admin_promotion_toggle', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function toggle(Promotion $promo, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('promotoggle' . $promo->getId(), $request->getPayload()->getString('_token'))) {
            $promo->setIsActive(!$promo->isActive());
            $em->flush();
        }

        return $this->redirectToRoute('admin_promotion_index');
    }

    #[Route('/{id}/delete', name: 'admin_promotion_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Promotion $promo, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('promodel' . $promo->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($promo);
            $em->flush();
            $this->addFlash('success', 'Promotion supprimée.');
        }

        return $this->redirectToRoute('admin_promotion_index');
    }
}
