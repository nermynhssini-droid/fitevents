<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Form\UserAdminType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/user')]
#[IsGranted('ROLE_ADMIN')]
final class UserController extends AbstractController
{
    #[Route('', name: 'admin_user_index', methods: ['GET'])]
    public function index(Request $request, UserRepository $repo): Response
    {
        $q = trim($request->query->getString('q'));

        $qb = $repo->createQueryBuilder('u')->orderBy('u.createdAt', 'DESC');
        if ($q !== '') {
            $qb->where('u.email LIKE :q OR u.firstName LIKE :q OR u.lastName LIKE :q')
               ->setParameter('q', '%' . $q . '%');   // paramètre = protection injection SQL
        }

        return $this->render('admin/user/index.html.twig', [
            'users' => $qb->getQuery()->getResult(),
            'q' => $q,
        ]);
    }

    #[Route('/new', name: 'admin_user_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        $user = new User();
        $form = $this->createForm(UserAdminType::class, $user, ['is_new' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setCreatedAt(new \DateTimeImmutable());
            $this->applyRoleAndPassword($form, $user, $hasher);
            $em->persist($user);
            $em->flush();
            $this->addFlash('success', 'Utilisateur créé.');

            return $this->redirectToRoute('admin_user_index');
        }

        return $this->render('admin/user/form.html.twig', [
            'form' => $form, 'title' => 'Nouvel utilisateur', 'isSelf' => false,
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_user_edit', methods: ['GET', 'POST'])]
    public function edit(User $user, Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        $isSelf = $this->isSelf($user);
        $form = $this->createForm(UserAdminType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Garde-fou : un admin ne peut pas se rétrograder ni se bloquer lui-même
            if ($isSelf && ($form->get('role')->getData() !== 'ROLE_ADMIN' || $user->isBlocked())) {
                $this->addFlash('danger', 'Vous ne pouvez pas retirer votre rôle admin ni bloquer votre propre compte.');

                return $this->redirectToRoute('admin_user_edit', ['id' => $user->getId()]);
            }

            $this->applyRoleAndPassword($form, $user, $hasher);
            $em->flush();
            $this->addFlash('success', 'Utilisateur modifié.');

            return $this->redirectToRoute('admin_user_index');
        }

        return $this->render('admin/user/form.html.twig', [
            'form' => $form, 'title' => 'Modifier l\'utilisateur', 'isSelf' => $isSelf,
        ]);
    }

    #[Route('/{id}/toggle-block', name: 'admin_user_toggle_block', methods: ['POST'])]
    public function toggleBlock(User $user, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('block' . $user->getId(), $request->getPayload()->getString('_token'))) {
            return $this->redirectToRoute('admin_user_index');
        }
        if ($this->isSelf($user)) {
            $this->addFlash('danger', 'Vous ne pouvez pas bloquer votre propre compte.');

            return $this->redirectToRoute('admin_user_index');
        }

        $user->setIsBlocked(!$user->isBlocked());
        $em->flush();
        $this->addFlash('success', $user->isBlocked() ? 'Compte bloqué.' : 'Compte débloqué.');

        return $this->redirectToRoute('admin_user_index');
    }

    #[Route('/{id}/delete', name: 'admin_user_delete', methods: ['POST'])]
    public function delete(User $user, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('delete' . $user->getId(), $request->getPayload()->getString('_token'))) {
            return $this->redirectToRoute('admin_user_index');
        }
        if ($this->isSelf($user)) {
            $this->addFlash('danger', 'Vous ne pouvez pas supprimer votre propre compte.');

            return $this->redirectToRoute('admin_user_index');
        }

        $em->remove($user);
        $em->flush();
        $this->addFlash('success', 'Utilisateur supprimé.');

        return $this->redirectToRoute('admin_user_index');
    }

    private function isSelf(User $user): bool
    {
        $me = $this->getUser();

        return $me instanceof User && $me->getId() === $user->getId();
    }

    private function applyRoleAndPassword(FormInterface $form, User $user, UserPasswordHasherInterface $hasher): void
    {
        // ROLE_USER est ajouté automatiquement par getRoles(), on ne stocke que ROLE_ADMIN
        $user->setRoles($form->get('role')->getData() === 'ROLE_ADMIN' ? ['ROLE_ADMIN'] : []);

        $plain = $form->get('plainPassword')->getData();
        if ($plain) {
            $user->setPassword($hasher->hashPassword($user, $plain));
        }
    }
}