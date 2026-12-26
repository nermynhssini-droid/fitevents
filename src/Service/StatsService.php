<?php

namespace App\Service;

use App\Entity\Event;
use App\Entity\Payment;
use App\Entity\Reservation;
use App\Entity\Review;
use App\Enum\PaymentStatus;
use App\Enum\ReservationStatus;
use Doctrine\ORM\EntityManagerInterface;

/** Statistiques du dashboard admin (revenus = paiements « Payé » uniquement). */
class StatsService
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    /** @return array{revenue: float, reservations: int, places: int, reviews: int, avgRating: float|null} */
    public function kpis(): array
    {
        $revenue = (float) $this->em->createQuery(
            'SELECT COALESCE(SUM(p.amount), 0) FROM ' . Payment::class . ' p WHERE p.status = :s'
        )->setParameter('s', PaymentStatus::Paid)->getSingleScalarResult();

        $res = $this->em->createQuery(
            'SELECT COUNT(r.id) AS n, COALESCE(SUM(r.nbPlaces), 0) AS places FROM ' . Reservation::class . ' r WHERE r.status != :c'
        )->setParameter('c', ReservationStatus::Cancelled)->getSingleResult();

        $rev = $this->em->createQuery(
            'SELECT COUNT(v.id) AS n, AVG(v.rating) AS avg FROM ' . Review::class . ' v'
        )->getSingleResult();

        return [
            'revenue' => $revenue,
            'reservations' => (int) $res['n'],
            'places' => (int) $res['places'],
            'reviews' => (int) $rev['n'],
            'avgRating' => null !== $rev['avg'] ? round((float) $rev['avg'], 1) : null,
        ];
    }

    /** Top événements : places vendues, revenu, taux de remplissage, note moyenne. */
    public function topEvents(int $limit = 10): array
    {
        $rows = $this->em->createQuery(
            'SELECT e.id, e.title, e.capacity, e.nbPlaces,
                    COALESCE(SUM(CASE WHEN r.status != :c THEN r.nbPlaces ELSE 0 END), 0) AS sold,
                    COALESCE(SUM(CASE WHEN r.status != :c THEN r.total ELSE 0 END), 0) AS revenue
             FROM ' . Event::class . ' e
             LEFT JOIN e.reservations r
             GROUP BY e.id
             ORDER BY sold DESC, e.title ASC'
        )->setParameter('c', ReservationStatus::Cancelled)->setMaxResults($limit)->getResult();

        $ratings = $this->em->createQuery(
            'SELECT IDENTITY(v.event) AS eid, AVG(v.rating) AS avg, COUNT(v.id) AS n FROM ' . Review::class . ' v GROUP BY v.event'
        )->getResult();
        $byEvent = [];
        foreach ($ratings as $r) {
            $byEvent[$r['eid']] = ['avg' => round((float) $r['avg'], 1), 'n' => (int) $r['n']];
        }

        foreach ($rows as &$row) {
            $row['sold'] = (int) $row['sold'];
            $row['revenue'] = (float) $row['revenue'];
            $row['fillRate'] = $row['capacity'] > 0 ? (int) round(100 * ($row['capacity'] - $row['nbPlaces']) / $row['capacity']) : 0;
            $row['rating'] = $byEvent[$row['id']] ?? null;
        }

        return $rows;
    }

    /** Places réservées par catégorie. */
    public function byCategory(): array
    {
        return $this->em->createQuery(
            'SELECT COALESCE(c.name, :none) AS name,
                    COALESCE(SUM(CASE WHEN r.status != :c THEN r.nbPlaces ELSE 0 END), 0) AS sold
             FROM ' . Event::class . ' e
             LEFT JOIN e.category c
             LEFT JOIN e.reservations r
             GROUP BY c.id
             ORDER BY sold DESC'
        )->setParameter('c', ReservationStatus::Cancelled)->setParameter('none', 'Sans catégorie')->getResult();
    }

    /** Performance par coach : événements, places vendues, note moyenne. */
    public function byCoach(): array
    {
        $rows = $this->em->createQuery(
            'SELECT co.id, co.firstName, co.lastName, co.speciality, COUNT(DISTINCT e.id) AS events,
                    COALESCE(SUM(CASE WHEN r.status != :c THEN r.nbPlaces ELSE 0 END), 0) AS sold
             FROM App\Entity\Coach co
             LEFT JOIN co.events e
             LEFT JOIN e.reservations r
             GROUP BY co.id
             ORDER BY sold DESC'
        )->setParameter('c', ReservationStatus::Cancelled)->getResult();

        $ratings = $this->em->createQuery(
            'SELECT IDENTITY(e.coach) AS cid, AVG(v.rating) AS avg FROM ' . Review::class . ' v JOIN v.event e WHERE e.coach IS NOT NULL GROUP BY e.coach'
        )->getResult();
        $byCoach = [];
        foreach ($ratings as $r) {
            $byCoach[$r['cid']] = round((float) $r['avg'], 1);
        }
        foreach ($rows as &$row) {
            $row['events'] = (int) $row['events'];
            $row['sold'] = (int) $row['sold'];
            $row['rating'] = $byCoach[$row['id']] ?? null;
        }

        return $rows;
    }

    /** Revenus des $months derniers mois (clé « Y-m »), mois vides inclus. */
    public function revenueByMonth(int $months = 6): array
    {
        $start = (new \DateTimeImmutable('first day of this month 00:00'))->modify('-' . ($months - 1) . ' months');

        $payments = $this->em->createQuery(
            'SELECT p.amount, p.paidAt FROM ' . Payment::class . ' p WHERE p.status = :s AND p.paidAt >= :start'
        )->setParameter('s', PaymentStatus::Paid)->setParameter('start', $start)->getResult();

        $out = [];
        for ($i = 0; $i < $months; ++$i) {
            $out[$start->modify("+$i months")->format('Y-m')] = 0.0;
        }
        foreach ($payments as $p) {
            $key = $p['paidAt']->format('Y-m');
            if (isset($out[$key])) {
                $out[$key] += $p['amount'];
            }
        }

        return $out;
    }

    /** Répartition des notes : [1 => n, ..., 5 => n]. */
    public function ratingDistribution(): array
    {
        $out = array_fill(1, 5, 0);
        foreach ($this->em->createQuery('SELECT v.rating, COUNT(v.id) AS n FROM ' . Review::class . ' v GROUP BY v.rating')->getResult() as $r) {
            $out[(int) $r['rating']] = (int) $r['n'];
        }

        return $out;
    }
}
