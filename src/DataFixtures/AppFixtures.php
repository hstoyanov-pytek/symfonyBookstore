<?php

namespace App\DataFixtures;

use App\Factory\AuthorFactory;
use App\Factory\BookFactory;
use App\Factory\LanguagesFactory;
use App\Factory\PublisherFactory;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        UserFactory::createOne([
            'roles' => ['ROLE_EDITOR'],
        ]);

        UserFactory::createOne([
            'roles' => ['ROLE_ADMIN'],
        ]);

        UserFactory::createOne();

        BookFactory::createMany(100);
        PublisherFactory::createMany(100);
        AuthorFactory::createMany(100);
        LanguagesFactory::createMany(50);
    }
}
