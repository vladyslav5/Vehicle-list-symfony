<?php

namespace App\DataFixtures;

use App\Entity\Vehicle;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {


        for ($i = 0; $i < 20; $i++) {
            $vehicle = new Vehicle();
            $vehicle->setModel("model" . $i);
            $vehicle->setYear(2000 + $i);
            $vehicle->setBrand("brand" . $i);
            $manager->persist($vehicle);
        }

        $manager->flush();
    }
}
