<?php

namespace App\Service;

use App\Entity\Event;
use App\Repository\EventRepository;
use Symfony\Component\HttpFoundation\RequestStack;

class CartService
{
    private const KEY = 'cart';

    public function __construct(
        private RequestStack $requestStack,
        private EventRepository $eventRepository,
    ) {
    }

    private function getRaw(): array
    {
        return $this->requestStack->getSession()->get(self::KEY, []);
    }

    private function save(array $cart): void
    {
        $this->requestStack->getSession()->set(self::KEY, $cart);
    }

    public function add(Event $event, int $qty): void
    {
        $cart = $this->getRaw();
        $id = $event->getId();
        $current = $cart[$id] ?? 0;
        // jamais plus que les places libres
        $cart[$id] = min($current + $qty, (int) $event->getNbPlaces());
        if ($cart[$id] <= 0) {
            unset($cart[$id]);
        }
        $this->save($cart);
    }

    public function remove(int $eventId): void
    {
        $cart = $this->getRaw();
        unset($cart[$eventId]);
        $this->save($cart);
    }

    public function clear(): void
    {
        $this->save([]);
    }

    /** @return array<int, array{event: Event, qty: int, subtotal: float}> */
    public function getItems(): array
    {
        $items = [];
        foreach ($this->getRaw() as $id => $qty) {
            $event = $this->eventRepository->find($id);
            if (!$event) {
                continue;
            }
            $items[] = [
                'event' => $event,
                'qty' => $qty,
                'subtotal' => $event->getPrice() * $qty,
            ];
        }

        return $items;
    }

    public function getTotal(): float
    {
        return array_sum(array_column($this->getItems(), 'subtotal'));
    }

    public function count(): int
    {
        return array_sum($this->getRaw());
    }
}