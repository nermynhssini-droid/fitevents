<?php

namespace App\Controller;

use App\Entity\User;
use App\Service\CartService;
use App\Service\PromotionService;
use App\Service\CheckoutService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/checkout')]
#[IsGranted('ROLE_USER')]
final class CheckoutController extends AbstractController
{
    #[Route('', name: 'app_checkout', methods: ['GET', 'POST'])]
    public function index(Request $request, CartService $cart, CheckoutService $checkout, PromotionService $promotions): Response
    {
        $items = $cart->getItems();
        if (!$items) {
            $this->addFlash('danger', 'Votre panier est vide.');

            return $this->redirectToRoute('app_cart');
        }

        if ($request->isMethod('POST')) {
            $method = $request->getPayload()->getString('method');

            if (!$this->isCsrfTokenValid('checkout', $request->getPayload()->getString('_token'))) {
                $this->addFlash('danger', 'Jeton de sécurité invalide.');
            } elseif (!in_array($method, CheckoutService::METHODS, true)) {
                $this->addFlash('danger', 'Méthode de paiement invalide.');
            } else {
                /** @var User $user */
                $user = $this->getUser();
                try {
                    
                    $checkout->checkout($user, $method);
                    $this->addFlash('success', 'Paiement accepté, vos réservations sont confirmées !');

                    return $this->redirectToRoute('app_reservations');
                } catch (\RuntimeException $e) {
                    $this->addFlash('danger', $e->getMessage());

                    return $this->redirectToRoute('app_cart');
                }
            }
        }

        return $this->render('checkout/index.html.twig', [
            'items' => $items,
            'total' => $cart->getTotal(),
            'promo' => $promotions->summary($cart->getTotal()),
            'methods' => CheckoutService::METHODS,
        ]);
    }
}