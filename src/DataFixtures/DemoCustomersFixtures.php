<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class DemoCustomersFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $customers = [
            ['amira', 'Amira', 'Khelifi', 'amira.khelifi@example.test', '+216 20 123 456'],
            ['youssef', 'Youssef', 'Mabrouk', 'youssef.mabrouk@example.test', '+216 21 234 567'],
            ['lina', 'Lina', 'Saïdi', 'lina.saidi@example.test', '+216 22 345 678'],
            ['sami', 'Sami', 'Jebali', 'sami.jebali@example.test', '+216 23 456 789'],
        ];

        foreach ($customers as [$key, $firstName, $lastName, $email, $phone]) {
            $customer = (new User())
                ->setEmail($email)
                ->setFirstName($firstName)
                ->setLastName($lastName)
                ->setPhone($phone)
                ->setRoles([])
                ->setCreatedAt(new \DateTimeImmutable())
                ->setIsBlocked(false);
            $customer->setPassword($this->hasher->hashPassword($customer, 'ClientDemo2026!'));

            $manager->persist($customer);
            $this->addReference('demo_customer_' . $key, $customer);
        }

        $manager->flush();
    }
}
