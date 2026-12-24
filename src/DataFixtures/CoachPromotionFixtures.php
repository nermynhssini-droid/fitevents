<?php

namespace App\DataFixtures;

use App\Entity\Coach;
use App\Entity\Event;
use App\Entity\Promotion;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

/** Membre 4 : coachs (affectés aux événements existants) et codes promo de démo. */
class CoachPromotionFixtures extends Fixture implements DependentFixtureInterface
{
    public function getDependencies(): array
    {
        return [EventFixtures::class];
    }

    public function load(ObjectManager $manager): void
    {
        $coaches = [
            'sara' => ['Sara', 'Ben Salah', 'Yoga & Pilates', 'Professeure de yoga certifiée, 10 ans d\'expérience.'],
            'karim' => ['Karim', 'Trabelsi', 'Course à pied & CrossFit', 'Ancien athlète national de demi-fond, coach de marathoniens.'],
            'nour' => ['Nour', 'Jaziri', 'Nutrition sportive', 'Nutritionniste diplômée, spécialiste de la performance.'],
            'amine' => ['Amine', 'Gharbi', 'Préparation physique', 'Coach sportif spécialisé en renforcement et entraînement fonctionnel. Il adapte chaque séance au niveau et aux objectifs du groupe.'],
            'ines' => ['Inès', 'Mansour', 'Mobilité & bien-être', 'Instructrice Pilates, elle privilégie une pratique progressive, attentive à la posture et accessible à tous.'],
        ];
        $objs = [];
        foreach ($coaches as $key => [$first, $last, $speciality, $bio]) {
            $coach = (new Coach())->setFirstName($first)->setLastName($last)->setSpeciality($speciality)->setBio($bio);
            $coach->setEmail(strtolower($first) . '@fitevents.com');
            $manager->persist($coach);
            $objs[$key] = $coach;
        }

        // affectation par mots-clés du titre (les événements viennent d'EventFixtures)
        $map = [
            'Yoga' => 'sara',
            'Course solidaire' => 'karim',
            'Pilates' => 'ines',
            'Mobilité' => 'ines',
            'Marathon' => 'karim',
            'Course nature' => 'karim',
            'Bootcamp' => 'amine',
            'Circuit training' => 'amine',
            'CrossFit' => 'karim',
            'Nutrition' => 'nour',
            'Fitness' => 'amine',
        ];
        foreach ($manager->getRepository(Event::class)->findAll() as $event) {
            foreach ($map as $keyword => $key) {
                if (str_contains($event->getTitle(), $keyword)) {
                    $event->setCoach($objs[$key]);
                    break;
                }
            }
        }

        $promos = [
            ['BIENVENUE10', 10, '-1 day', '+6 months', null],
            ['FIT20', 20, '-1 day', '+3 months', 50],
        ];
        foreach ($promos as [$code, $percent, $from, $to, $max]) {
            $promo = (new Promotion())
                ->setCode($code)
                ->setDiscountPercent($percent)
                ->setStartDate(new \DateTimeImmutable($from))
                ->setEndDate(new \DateTimeImmutable($to))
                ->setMaxUses($max);
            $manager->persist($promo);
        }

        $manager->flush();
    }
}
