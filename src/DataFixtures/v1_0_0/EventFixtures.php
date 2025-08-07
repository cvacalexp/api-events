<?php

namespace App\DataFixtures\v1_0_0;

use App\Entity\Event;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use Gedmo\Translatable\Entity\Repository\TranslationRepository;

class EventFixtures extends Fixture implements FixtureGroupInterface
{
    /**
     * @param ObjectManager $manager
     */
    public function load(ObjectManager $manager)
    {

        $eventTypeRepository = $manager->getRepository(Event::class);

        foreach ($this->data() as $value) {

            $event = $eventTypeRepository->findOneBy(['code' => $value['code']]);

            if (is_null($event)) {
                $event = new Event();
                $event->setCode($value['code']);
            }

            $event->setName($value['nameEN']);
            $event->setIsStop($value['isTop']);
            /** @var TranslationRepository $repositoryEN */
            $repositoryEN = $manager->getRepository('Gedmo\\Translatable\\Entity\\Translation');
            $repositoryEN->translate($event, 'name', 'EN', $value['nameEN']);
            $manager->persist($event);
            /** @var TranslationRepository $repositoryES */
            $repositoryES = $manager->getRepository('Gedmo\\Translatable\\Entity\\Translation');
            $repositoryES->translate($event, 'name', 'ES', $value['nameES']);
            $manager->persist($event);
        }

        $manager->flush();
    }

    private function data():array
    {
        return [
            ['code' => 'LGT','nameEN' => 'Logout','nameES' => 'Cierre de Sesión','isTop' => true],
            ['code' => 'CPC','nameEN' => 'Counter Pre-Closing','nameES' => 'PreCierre de Caja','isTop' => true],
            ['code' => 'CCS','nameEN' => 'Counter Closing','nameES' => 'Cierre de Caja','isTop' => true],
            ['code' => 'SIN','nameEN' => 'Session Inactive','nameES' => 'Sesión Inactiva','isTop' => true],
            ['code' => 'CCD','nameEN' => 'Counter Closing Denied','nameES' => 'Denegado Cierre de Caja','isTop' => true],
            ['code' => 'COP','nameEN' => 'Counter Opening','nameES' => 'Apertura de Caja','isTop' => false],
            ['code' => 'QEM','nameEN' => 'Queue Manager','nameES' => 'Turnero','isTop' => false],
            ['code' => 'UPS','nameEN' => 'Update Stock','nameES' => 'Actualización Inventario','isTop' => false],
            ['code' => 'CCI','nameEN' => 'Courier Check In','nameES' => 'Ingreso Inventario','isTop' => false],
            ['code' => 'CCO','nameEN' => 'Courier Check Out','nameES' => 'Salida Inventario','isTop' => false],
            ['code' => 'IHA','nameEN' => 'Incident Handling','nameES' => 'Manejo de Incidentes','isTop' => false],
            ['code' => 'PKP','nameEN' => 'Pickup','nameES' => 'Entrega','isTop' => false],
            ['code' => 'DRP','nameEN' => 'Dropoff','nameES' => 'Ingreso ACI','isTop' => false],
            ['code' => 'SHP','nameEN' => 'Shipment','nameES' => 'Envío','isTop' => false],
            ['code' => 'ROP','nameEN' => 'Operations Report','nameES' => 'Reporte Operaciones','isTop' => false],
            ['code' => 'SPM','nameEN' => 'Service Point Movement','nameES' => 'Movimiento Service Point','isTop' => false],
            ['code' => 'RSI','nameEN' => 'Single Incomes Report','nameES' => 'Reporte Ingresos Únicos','isTop' => false],
            ['code' => 'RSU','nameEN' => 'Supplies Report','nameES' => 'Reporte Suministros','isTop' => false],
            ['code' => 'KDP','nameEN' => 'Kiosko Dropoff','nameES' => 'Kiosko Dropoff','isTop' => false],
            ['code' => 'KPW','nameEN' => 'Kiosko Prework','nameES' => 'Kiosko Prework','isTop' => false]
        ];
    }

    public static function getGroups(): array
    {
        return ['1.0.0'];
    }
}