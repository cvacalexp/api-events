<?php

namespace App\DataFixtures\v1_0_0;

use App\Entity\DelegationType;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;

class DelegationTypeFixtures extends Fixture implements FixtureGroupInterface
{
    /**
     * @param ObjectManager $manager
     */
    public function load(ObjectManager $manager)
    {

        $delegationTypeRepository = $manager->getRepository(DelegationType::class);

        foreach ($this->data() as $value) {

            $delegationType = $delegationTypeRepository->findOneBy(['code' => $value['code']]);

            if (is_null($delegationType)) {
                $delegationType = new DelegationType();
                $delegationType->setCode($value['code']);
            }

            $delegationType->setName($value['name']);
            $manager->persist($delegationType);
        }

        $manager->flush();
    }

    private function data():array
    {
        return [
            ['code' => 'DPR','name' => 'Dropoff'],
            ['code' => 'CNT','name' => 'Counter Service']
        ];
    }



    public static function getGroups(): array
    {
        return ['1.0.0'];
    }
}