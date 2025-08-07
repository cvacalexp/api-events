<?php

namespace App\DataFixtures\v1_0_0;

use App\Entity\Action;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use Gedmo\Translatable\Entity\Repository\TranslationRepository;

class ActionFixtures extends Fixture implements FixtureGroupInterface
{
    /**
     * @param ObjectManager $manager
     */
    public function load(ObjectManager $manager)
    {

        $actionTypeRepository = $manager->getRepository(Action::class);

        foreach ($this->data() as $value) {

            $action = $actionTypeRepository->findOneBy(['code' => $value['code']]);

            if (is_null($action)) {
                $action = new Action();
                $action->setCode($value['code']);
            }

            if(!empty($value['stopCode']))
                $action->setStopCode($value['stopCode']);

            $action->setName($value['nameEN']);
            /** @var TranslationRepository $repositoryEN */
            $repositoryEN = $manager->getRepository('Gedmo\\Translatable\\Entity\\Translation');
            $repositoryEN->translate($action, 'name', 'EN', $value['nameEN']);
            $manager->persist($action);
            /** @var TranslationRepository $repositoryES */
            $repositoryES = $manager->getRepository('Gedmo\\Translatable\\Entity\\Translation');
            $repositoryES->translate($action, 'name', 'ES', $value['nameES']);
            $manager->persist($action);
        }

        $manager->flush();
    }

    private function data():array
    {
        return [
            ['code' => 'LNT','nameEN' => 'Lunch Time','nameES' => 'Hora de comida','stopCode' => '5'],
            ['code' => 'TOT','nameEN' => 'Toilet Time','nameES' => 'Salida al sanitario','stopCode' => '6'],
            ['code' => 'OTH','nameEN' => 'Other','nameES' => 'Otro','stopCode' => '9'],
            ['code' => 'COC','nameEN' => 'Counter Cut','nameES' => 'Corte de Caja','stopCode' => '8'],
            ['code' => 'EDA','nameEN' => 'End of Day','nameES' => 'Termino de jornada','stopCode' => '7'],
            ['code' => 'ICT','nameEN' => 'Inactivity','nameES' => 'Inactividad','stopCode' => '9'],
            ['code' => 'CER','nameEN' => 'Counter Error','nameES' => 'Error de Caja','stopCode' => ''],
            ['code' => 'SDA','nameEN' => 'Start of Day','nameES' => 'Inicio de jornada','stopCode' => ''],
            ['code' => 'QMI','nameEN' => 'QM Login','nameES' => 'Turnero Inicio Sesión','stopCode' => ''],
            ['code' => 'QME','nameEN' => 'Enable Station','nameES' => 'Habilitar Puesto de Trabajo','stopCode' => ''],
            ['code' => 'QMD','nameEN' => 'Disable Station','nameES' => 'Deshabilitar Puesto de Trabajo','stopCode' => ''],
            ['code' => 'QMO','nameEN' => 'QM Logout','nameES' => 'Turnero Cierre Sesión','stopCode' => ''],
            ['code' => 'STU','nameEN' => 'Start of Turn','nameES' => 'Inicio de Turno','stopCode' => ''],
            ['code' => 'ATU','nameEN' => 'Reannouced Turn','nameES' => 'Anuncio de Turno','stopCode' => ''],
            ['code' => 'RTU','nameEN' => 'Recalled Turn','nameES' => 'Rellamada de Turno','stopCode' => ''],
            ['code' => 'CTU','nameEN' => 'Cancel Turn','nameES' => 'Fin de Turno','stopCode' => ''],
            ['code' => 'FTU','nameEN' => 'Finish Turn','nameES' => 'Fin de Turno','stopCode' => ''],
            ['code' => 'DET','nameEN' => 'Delegate Turn','nameES' => 'Delegar Turno','stopCode' => ''],
            ['code' => 'STR','nameEN' => 'Start','nameES' => 'Inicio','stopCode' => ''],
            ['code' => 'END','nameEN' => 'End','nameES' => 'Fin','stopCode' => ''],
            ['code' => 'PKV','nameEN' => 'Pickup Validation','nameES' => 'Entrega Validacion','stopCode' => ''],
            ['code' => 'PKS','nameEN' => 'Pickup Signature','nameES' => 'Entrega Firma','stopCode' => ''],
            ['code' => 'PKP','nameEN' => 'Pickup Payment','nameES' => 'Entrega Pago','stopCode' => ''],
            ['code' => 'DRV','nameEN' => 'Dropoff Validation','nameES' => 'Dropoff Validación','stopCode' => ''],
            ['code' => 'DRC','nameEN' => 'Dropoff Confirmation','nameES' => 'Dropoff Confirmación','stopCode' => ''],
            ['code' => 'SHQ','nameEN' => 'Shipment Quote','nameES' => 'Envio Cotización','stopCode' => ''],
            ['code' => 'SHS','nameEN' => 'Shipment Shipper/Consignee','nameES' => 'Envio Remitente/Destinatario','stopCode' => ''],
            ['code' => 'SHT','nameEN' => 'Shipment Parties','nameES' => 'Envio Exportador/Importador','stopCode' => ''],
            ['code' => 'SHC','nameEN' => 'Shipment Customs','nameES' => 'Envio Customs','stopCode' => ''],
            ['code' => 'SHI','nameEN' => 'Shipment Commercial Invoice','nameES' => 'Envio Carta Comercial','stopCode' => ''],
            ['code' => 'SHP','nameEN' => 'Shipment Payment','nameES' => 'Envio Pago','stopCode' => ''],
            ['code' => 'SHM','nameEN' => 'Shipment Summary','nameES' => 'Envio Resumen','stopCode' => ''],
            ['code' => 'ERL','nameEN' => 'Early Leave','nameES' => 'Salida Temprana','stopCode' => ''],
            ['code' => 'PRC','nameEN' => 'Piece reception ','nameES' => 'Recepción de Pieza','stopCode' => ''],
            ['code' => 'PRT','nameEN' => 'Printing ticket','nameES' => 'Impresión de Ticket','stopCode' => ''],
            ['code' => 'STV','nameEN' => 'Scan ticket and validation','nameES' => 'Escaneo y Validación de Ticket','stopCode' => ''],
            ['code' => 'PRL','nameEN' => 'Sticky label printing','nameES' => 'Impresión de Etiqueta','stopCode' => ''],
            ['code' => 'NLP','nameEN' => 'No sticky label printed','nameES' => 'No se imprime Etiqueta','stopCode' => ''],
            ['code' => 'NRP','nameEN' => 'No receipt printed','nameES' => 'No se imprime Recibo','stopCode' => ''],
            ['code' => 'TER','nameEN' => 'Time error','nameES' => 'Error de Tiempo','stopCode' => ''],
            ['code' => 'GFL','nameEN' => 'General Failure','nameES' => 'Fallo General','stopCode' => ''],
            ['code' => 'UNL','nameEN' => 'Unsuccessful Login','nameES' => 'Login Fallido','stopCode' => ''],
            ['code' => 'CAI','nameEN' => 'Customer account indentification','nameES' => 'Identificación de cuenta de cliente','stopCode' => ''],
            ['code' => 'DIS','nameEN' => 'Dimensions submitting','nameES' => 'Envío de dimensiones','stopCode' => ''],
            ['code' => 'MER','nameEN' => 'Meassuring error','nameES' => 'Error de medición','stopCode' => ''],
            ['code' => 'ITI','nameEN' => 'Invalid Tiket Identidication','nameES' => 'Identificación de Ticket no Valida','stopCode' => ''],
            ['code' => 'NGP','nameEN' => 'No guide printed','nameES' => 'No se imprime Guía','stopCode' => ''],
            ['code' => 'QUS','nameEN' => 'Quotation data submitting','nameES' => 'Envío de datos de cotización','stopCode' => ''],
            ['code' => 'SDS','nameEN' => 'Shipment data submitting','nameES' => 'Envío de datos de envío','stopCode' => ''],

        ];
    }


    public static function getGroups(): array
    {
        return ['1.0.0'];
    }
}