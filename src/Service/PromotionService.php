<?php

namespace App\Service;

use App\Entity\Promotion;
use App\Repository\PromotionRepository;
use Symfony\Component\HttpFoundation\RequestStack;

/** Gère le code promo appliqué au panier (stocké en session). */
class PromotionService
{
    private const KEY = 'promo_code';

    public function __construct(
        private RequestStack $requestStack,
        private PromotionRepository $promotions,
    ) {
    }

    /** @throws \RuntimeException si le code est inconnu ou inutilisable */
    public function apply(string $code): Promotion
    {
        $promo = $this->promotions->findOneByCode($code);
        if (!$promo) {
            throw new \RuntimeException('Code promo inconnu.');
        }
        if ($reason = $promo->getInvalidReason()) {
            throw new \RuntimeException($reason);
        }

        $this->requestStack->getSession()->set(self::KEY, $promo->getCode());

        return $promo;
    }

    public function clear(): void
    {
        $this->requestStack->getSession()->remove(self::KEY);
    }

    /** Promotion en cours, ou null (et nettoyage de la session si elle n'est plus valable). */
    public function getCurrent(): ?Promotion
    {
        $code = $this->requestStack->getSession()->get(self::KEY);
        if (!$code) {
            return null;
        }
        $promo = $this->promotions->findOneByCode($code);
        if (!$promo || $promo->getInvalidReason()) {
            $this->clear();

            return null;
        }

        return $promo;
    }

    /** @return array{promo: ?Promotion, discount: float, final: float} */
    public function summary(float $total): array
    {
        $promo = $this->getCurrent();
        $final = $this->discountedAmount($total, $promo);

        return ['promo' => $promo, 'discount' => round($total - $final, 2), 'final' => $final];
    }

    public function discountedAmount(float $amount, ?Promotion $promo): float
    {
        if (!$promo) {
            return $amount;
        }

        return round($amount * (100 - $promo->getDiscountPercent()) / 100, 2);
    }
}
