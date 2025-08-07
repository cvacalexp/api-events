<?php

namespace App\DataFixtures\v1_0_0;

use App\Entity\Status;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use Gedmo\Translatable\Entity\Repository\TranslationRepository;

class StatusFixtures extends Fixture implements FixtureGroupInterface
{
    /**
     * @param ObjectManager $manager
     */
    public function load(ObjectManager $manager)
    {

        $statusTypeRepository = $manager->getRepository(Status::class);

        foreach ($this->data() as $value) {

            $status = $statusTypeRepository->findOneBy(['code' => $value['code']]);

            if (is_null($status)) {
                $status = new Status();
                $status->setCode($value['code']);
            }

            $status->setName($value['nameEN']);
            /** @var TranslationRepository $repositoryEN */
            $repositoryEN = $manager->getRepository('Gedmo\\Translatable\\Entity\\Translation');
            $repositoryEN->translate($status, 'name', 'EN', $value['nameEN']);
            $manager->persist($status);
            /** @var TranslationRepository $repositoryES */
            $repositoryES = $manager->getRepository('Gedmo\\Translatable\\Entity\\Translation');
            $repositoryES->translate($status, 'name', 'ES', $value['nameES']);
            $manager->persist($status);
        }

        $manager->flush();
    }

    private function data():array
    {
        return [
            ['code' => 'AV','nameEN' => 'Available','nameES' => 'Disponible'],
            ['code' => 'CS','nameEN' => 'Customer Service','nameES' => 'Atención Cliente'],
            ['code' => 'BO','nameEN' => 'Busy Operational','nameES' => 'Ocupado Operacional'],
            ['code' => 'BA','nameEN' => 'Busy Available','nameES' => 'Ocupado Disponible'],
            ['code' => 'ST','nameEN' => 'Stopped','nameES' => 'Detenido'],
            ['code' => 'OS','nameEN' => 'Out of Service','nameES' => 'Fuera de Servicio']

        ];
    }



    public static function getGroups(): array
    {
        return ['1.0.0'];
    }
}