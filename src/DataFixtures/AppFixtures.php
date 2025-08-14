<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\FlatMate;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $flatMate1 = new FlatMate('Sid', 'Wannink', 'sid', '', ['ROLE_FLATMATE'], null);
        $flatMate2 = new FlatMate('admin', 'admin', 'admin', '', ['ROLE_ADMIN_FLATMATE'], null);

        $flatMate1->setPassword($this->passwordHasher->hashPassword($flatMate1, '1234'));
        $flatMate2->setPassword($this->passwordHasher->hashPassword($flatMate2, '1234'));

        $manager->persist($flatMate1);
        $manager->persist($flatMate2);

        $manager->flush();
    }
}
