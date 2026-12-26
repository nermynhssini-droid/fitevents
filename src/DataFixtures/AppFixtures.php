<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Location;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $categories = [
            'Sport',
            'Musique',
            'Technologie',
            'Culture',
            'Formation',
            'Fitness',
            'Bien-être',
            'Course à pied',
            'Nutrition',
        ];

        foreach ($categories as $name) {
            $category = new Category();
            $category->setName($name);
            $manager->persist($category);
        }

        $locations = [
            [
                'name' => 'Stade Olympique de Radès',
                'address' => 'Radès',
                'city' => 'Ben Arous',
            ],
            [
                'name' => 'Cité de la Culture',
                'address' => 'Avenue Mohamed V',
                'city' => 'Tunis',
            ],
            [
                'name' => 'Palais des Sports',
                'address' => 'El Menzah',
                'city' => 'Tunis',
            ],
            [
                'name' => 'Centre de Conférences',
                'address' => 'Centre-ville',
                'city' => 'Sousse',
            ],
            [
                'name' => 'Plage de La Marsa',
                'address' => 'Avenue Taieb Mhiri',
                'city' => 'La Marsa',
            ],
            [
                'name' => 'Esplanade de Sidi Bou Saïd',
                'address' => 'Place 7 Novembre',
                'city' => 'Sidi Bou Saïd',
            ],
            [
                'name' => 'Parc du Belvédère',
                'address' => 'Avenue Taieb Mehiri',
                'city' => 'Tunis',
            ],
            [
                'name' => 'Complexe sportif El Menzah',
                'address' => 'Cité Olympique',
                'city' => 'Tunis',
            ],
            [
                'name' => 'Corniche de Hammamet',
                'address' => 'Avenue de la République',
                'city' => 'Hammamet',
            ],
        ];

        foreach ($locations as $data) {
            $location = new Location();
            $location->setName($data['name']);
            $location->setAddress($data['address']);
            $location->setCity($data['city']);

            $manager->persist($location);
        }

        $manager->flush();
    }
}
