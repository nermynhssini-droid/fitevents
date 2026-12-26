<?php

namespace App\Controller;

use App\Entity\Event;
use App\Service\CartService;
use App\Service\PromotionService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/cart')]
#[IsGranted('ROLE_USER')]
final class CartController extends AbstractController
{
    #[Route('', name: 'app_cart', methods: ['GET'])]
    public function index(CartService $cart, PromotionService $promotions): Response
    {
        return $this->render('cart/index.html.twig', [
            'items' => $cart->getItems(),
            'total' => $cart->getTotal(),
            'promo' => $promotions->summary($cart->getTotal()),
        ]);
    }

    #[Route('/add/{id}', name: 'app_cart_add', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function add(Event $event, Request $request, CartService $cart): Response
    {
        if (!$this->isCsrfTokenValid('cart_add' . $event->getId(), $request->getPayload()->getString('_token'))) {
            return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
        }

        $qty = max(1, $request->getPayload()->getInt('qty', 1));

        if ($event->getNbPlaces() <= 0 || $event->getStartDate() < new \DateTimeImmutable()) {
            $this->addFlash('danger', 'Cet événement n\'est plus disponible.');

            return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
        }

        $cart->add($event, $qty);
        $this->addFlash('success', 'Ajouté au panier.');

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/remove/{id}', name: 'app_cart_remove', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function remove(int $id, Request $request, CartService $cart): Response
    {
        if ($this->isCsrfTokenValid('cart_remove' . $id, $request->getPayload()->getString('_token'))) {
            $cart->remove($id);
        }

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/promo', name: 'app_cart_promo', methods: ['POST'])]
    public function applyPromo(Request $request, PromotionService $promotions): Response
    {
        if ($this->isCsrfTokenValid('cart_promo', $request->getPayload()->getString('_token'))) {
            try {
                $promo = $promotions->apply($request->getPayload()->getString('code'));
                $this->addFlash('success', sprintf('Code %s appliqué : -%d %%.', $promo->getCode(), $promo->getDiscountPercent()));
            } catch (\RuntimeException $e) {
                $this->addFlash('danger', $e->getMessage());
            }
        }

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/promo/remove', name: 'app_cart_promo_remove', methods: ['POST'])]
    public function removePromo(Request $request, PromotionService $promotions): Response
    {
        if ($this->isCsrfTokenValid('cart_promo', $request->getPayload()->getString('_token'))) {
            $promotions->clear();
        }

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/clear', name: 'app_cart_clear', methods: ['POST'])]
    public function clear(Request $request, CartService $cart): Response
    {
        if ($this->isCsrfTokenValid('cart_clear', $request->getPayload()->getString('_token'))) {
            $cart->clear();
        }

        return $this->redirectToRoute('app_cart');
    }
}