<?php

namespace App\DataFixtures;

use App\Entity\Event;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;

class EventFixtures extends Fixture implements FixtureGroupInterface
{
    public static function getGroups(): array
{
    return ['events'];
}
    public function load(ObjectManager $manager): void
    {
        $events = [
            [
                'title' => 'Comar Marathon de Tunis 2026',
                'description' => "Course de 42 km à travers les plus beaux quartiers de Tunis. Ravitaillements tous les 5 km, médaille pour chaque finisseur et t-shirt officiel inclus. Départ du Tunis centre ville .",
                'start' => '+2 weeks 07:00',
                'hours' => 6,
                'price' => 60,
                'places' => 500,
                'image' => 'marathon.jpg',      
            ],
            [
                'title' => 'Yoga au lever du soleil à Sidi Bou Saïd',
                'description' => "Séance de yoga en plein air face à la mer, adaptée à tous les niveaux. Apportez votre tapis et une bouteille d'eau. Thé à la menthe offert après la séance.",
                'start' => '+2 weeks 06:30',
                'hours' => 2,
                'price' => 25,
                'places' => 30,
                'image' => 'yoga.jpg',      
            ],
            [
                'title' => 'Bootcamp Beach Workout La Marsa',
                'description' => "Entraînement intensif en groupe sur la plage : cardio, renforcement musculaire et circuits en équipe. Niveau intermédiaire. Coach diplômé sur place.",
                'start' => '+5 weeks 09:00',
                'hours' => 2,
                'price' => 35,
                'places' => 40,
                'image' => 'bootcamp.jpg',      
            ],
            [
                'title' => 'Atelier Nutrition et Performance',
                'description' => "Apprenez à composer vos repas pour progresser : macros, hydratation, collations avant et après l'effort. Animé par une nutritionniste diplômée. Livret de recettes offert.",
                'start' => '+7 weeks 15:00',
                'hours' => 3,
                'price' => 20,
                'places' => 25,
                'image' => 'nutrition.jpg',      
            ],
            [
                'title' => 'Tunis CrossFit Challenge',
                'description' => "Compétition par équipes de 2 avec 4 épreuves (WODs) et classement final. Trois catégories : débutant, intermédiaire, élite. Podium récompensé.",
                'start' => '+10 weeks 09:00',
                'hours' => 9,
                'price' => 80,
                'places' => 60,
                'image' => 'crossfit.jpg',      
            ],
            [
                'title' => 'Journée portes ouvertes Fitness',
                'description' => "Découvrez gratuitement toutes les disciplines : zumba, pilates, boxe, musculation. Aucune inscription de niveau requise.",
                'start' => '+10 days 10:00',
                'hours' => 7,
                'price' => 0,
                'places' => 100,
                'image' => 'portes-ouvertes.jpg',      
            ],
        ];

        foreach ($events as $data) {
            $start = new \DateTimeImmutable($data['start']);

            $event = new Event();
            $event->setTitle($data['title']);
            $event->setDescription($data['description']);
            $event->setStartDate($start);
            $event->setEndDate($start->modify('+' . $data['hours'] . ' hours'));
            $event->setPrice($data['price']);
            $event->setNbPlaces($data['places']);
            $event->setCapacity($data['places']);
            $event->setCreatedAt(new \DateTimeImmutable());
            // pas d'image : l'accueil affiche un dégradé à la place
            $uploadDir = __DIR__ . '/../../public/uploads/events/';
$sourceDir = __DIR__ . '/../../assets/fixtures/events/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0775, true);
}

$source = $sourceDir . $data['image'];
if (is_file($source)) {
    copy($source, $uploadDir . $data['image']);
    $event->setImages([$data['image']]);
}

            $manager->persist($event);
        }

        $manager->flush();
    }
}