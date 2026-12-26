<?php

namespace App\DataFixtures;

use App\Entity\Event;
use App\Entity\Category;
use App\Entity\Location;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;

class EventFixtures extends Fixture implements FixtureGroupInterface, DependentFixtureInterface
{
    public static function getGroups(): array
    {
        return ['events'];
    }

    public function getDependencies(): array
    {
        return [AppFixtures::class];
    }

    public function load(ObjectManager $manager): void
    {
        $events = [
            [
                'title' => 'Marathon de Tunis — le grand rendez-vous',
                'description' => "Relevez le défi du marathon sur un parcours de 42 km à travers Tunis. Des points de ravitaillement sont prévus tout au long du parcours et une équipe d'encadrement sera présente au départ et à l'arrivée. Réservé aux coureurs préparés à cette distance ; pensez à consulter le règlement et les conseils pratiques avant le jour J.",
                'start' => '+2 weeks 07:00',
                'hours' => 6,
                'price' => 60,
                'places' => 500,
                'image' => 'marathon.jpg',
                'category' => 'Course à pied',
                'location' => 'Stade Olympique de Radès',
            ],
            [
                'title' => 'Yoga au lever du soleil à Sidi Bou Saïd',
                'description' => "Commencez la journée par une séance de yoga accessible aux débutants comme aux pratiquants réguliers, dans un cadre ouvert sur la mer. Prévoyez votre tapis, une tenue confortable et une bouteille d'eau. La séance se termine par un moment de détente et une boisson chaude.",
                'start' => '+2 weeks 06:30',
                'hours' => 2,
                'price' => 25,
                'places' => 30,
                'image' => 'yoga.jpg',
                'category' => 'Bien-être',
                'location' => 'Esplanade de Sidi Bou Saïd',
            ],
            [
                'title' => 'Bootcamp Beach Workout La Marsa',
                'description' => "Un entraînement collectif en plein air qui alterne cardio, renforcement musculaire et exercices en équipe. Le coach propose des variantes pour adapter l'intensité à votre niveau. Venez en tenue de sport, avec de l'eau et une serviette ; aucun équipement n'est nécessaire.",
                'start' => '+5 weeks 09:00',
                'hours' => 2,
                'price' => 35,
                'places' => 40,
                'image' => 'bootcamp.jpg',
                'category' => 'Fitness',
                'location' => 'Plage de La Marsa',
            ],
            [
                'title' => 'Atelier Nutrition et Performance',
                'description' => "Découvrez les bases d'une alimentation adaptée à votre pratique sportive : équilibre des repas, hydratation et idées de collations avant ou après l'effort. Repartez avec des repères simples et des exemples de menus à adapter à vos objectifs. Temps de questions-réponses inclus.",
                'start' => '+7 weeks 15:00',
                'hours' => 3,
                'price' => 20,
                'places' => 25,
                'image' => 'nutrition.jpg',
                'category' => 'Nutrition',
                'location' => 'Centre de Conférences',
            ],
            [
                'title' => 'Tunis CrossFit Challenge',
                'description' => "Participez à une journée de défis fonctionnels en binôme, avec plusieurs épreuves adaptées aux catégories débutant, intermédiaire et confirmé. L'organisation communiquera les mouvements et le règlement avant l'événement. Une expérience conviviale pour se dépasser et encourager les autres équipes.",
                'start' => '+10 weeks 09:00',
                'hours' => 9,
                'price' => 80,
                'places' => 60,
                'image' => 'crossfit.webp',
                'category' => 'Fitness',
                'location' => 'Complexe sportif El Menzah',
            ],
            [
                'title' => 'Journée portes ouvertes Fitness',
                'description' => "Explorez plusieurs disciplines lors d'une journée découverte : mobilité, renforcement, cardio et cours collectifs. Des séances courtes permettent de tester les activités et d'échanger avec les coachs. Entrée gratuite sur inscription, dans la limite des places disponibles.",
                'start' => '+10 days 10:00',
                'hours' => 7,
                'price' => 0,
                'places' => 100,
                'image' => 'portes-ouvertes.jpg',
                'category' => 'Fitness',
                'location' => 'Palais des Sports',
            ],
            [
                'title' => 'Mobilité & Pilates — bouger en douceur',
                'description' => "Une séance guidée pour travailler la mobilité, la posture et le renforcement profond à votre rythme. Les exercices sont accessibles sans expérience préalable et peuvent être adaptés selon vos besoins. Apportez un tapis et portez une tenue confortable.",
                'start' => '+3 days 10:00',
                'hours' => 1,
                'price' => 30,
                'places' => 24,
                'image' => 'yoga.jpg',
                'category' => 'Bien-être',
                'location' => 'Parc du Belvédère',
            ],
            [
                'title' => 'Course nature — les sentiers de Hammamet',
                'description' => "Une sortie encadrée pour découvrir les sentiers de Hammamet en petit groupe. Le parcours et l'allure sont adaptés aux participants ; une première expérience de course régulière est recommandée. Prévoyez des chaussures adaptées, de l'eau et une tenue appropriée à la météo.",
                'start' => '+4 weeks 08:00',
                'hours' => 3,
                'price' => 40,
                'places' => 35,
                'image' => 'marathon.jpg',
                'category' => 'Course à pied',
                'location' => 'Corniche de Hammamet',
            ],
            [
                'title' => 'Circuit training en plein air',
                'description' => "Enchaînez des ateliers de cardio et de renforcement dans une séance conviviale en petit groupe. Chaque exercice propose plusieurs niveaux de difficulté et le coach vous accompagne pour garder une pratique maîtrisée. Une activité idéale pour reprendre ou varier son entraînement.",
                'start' => '+6 weeks 09:30',
                'hours' => 1,
                'price' => 25,
                'places' => 30,
                'image' => 'bootcamp.jpg',
                'category' => 'Fitness',
                'location' => 'Parc du Belvédère',
            ],
            [
                'title' => 'Course solidaire autour du lac de Tunis',
                'description' => "Une course conviviale de 5 km autour du lac, ouverte aux coureurs et aux marcheurs. Les participants ont profité d'un échauffement collectif et d'un ravitaillement à l'arrivée. Merci à toutes et à tous pour cette belle matinée sportive et solidaire.",
                'start' => '-2 months 08:00',
                'hours' => 3,
                'price' => 15,
                'places' => 80,
                'image' => 'marathon.jpg',
                'category' => 'Course à pied',
                'location' => 'Parc du Belvédère',
                'reference' => 'event_finished_run',
            ],
            [
                'title' => 'Yoga & respiration au bord de la mer',
                'description' => "Une séance matinale consacrée aux mouvements doux, à la respiration et à la relaxation, dans le cadre paisible de Sidi Bou Saïd. Les participants ont pu suivre les exercices à leur rythme et repartir avec quelques pratiques simples à refaire chez soi.",
                'start' => '-1 month 09:00',
                'hours' => 2,
                'price' => 20,
                'places' => 24,
                'image' => 'yoga.jpg',
                'category' => 'Bien-être',
                'location' => 'Esplanade de Sidi Bou Saïd',
                'reference' => 'event_finished_yoga',
            ],
        ];

        $categoryRepository = $manager->getRepository(Category::class);
        $locationRepository = $manager->getRepository(Location::class);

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
            $event->setCategory($categoryRepository->findOneBy(['name' => $data['category']]));
            $event->setLocation($locationRepository->findOneBy(['name' => $data['location']]));

            $uploadDir = __DIR__ . '/../../public/uploads/events/';
            $source = __DIR__ . '/../../assets/fixtures/events/' . $data['image'];

            if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
                throw new \RuntimeException(sprintf('Impossible de créer le dossier des images : %s', $uploadDir));
            }
            if (!is_file($source)) {
                throw new \RuntimeException(sprintf('Image de démonstration introuvable : %s', $source));
            }
            if (!copy($source, $uploadDir . $data['image'])) {
                throw new \RuntimeException(sprintf('Impossible de copier l’image : %s', $source));
            }
            $event->setImages([$data['image']]);

            $manager->persist($event);
            if (isset($data['reference'])) {
                $this->addReference($data['reference'], $event);
            }
        }

        $manager->flush();
    }
}