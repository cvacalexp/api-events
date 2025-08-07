<?php

namespace App\DataFixtures\v1_0_0;

use App\Entity\Action;
use App\Entity\Event;
use App\Entity\EventActionStatus;
use App\Entity\Status;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class EventActionStatusFixtures extends Fixture implements FixtureGroupInterface, DependentFixtureInterface
{
    /**
     * @param ObjectManager $manager
     */
    public function load(ObjectManager $manager)
    {

        $eventActionStatusTypeRepository = $manager->getRepository(EventActionStatus::class);
        $eventTypeRepository = $manager->getRepository(Event::class);
        $actionTypeRepository = $manager->getRepository(Action::class);
        $statusTypeRepository = $manager->getRepository(Status::class);

        foreach ($this->data() as $value) {

            $event = $eventTypeRepository->findOneBy(['code' => $value['codeEvent']]);
            $action = $actionTypeRepository->findOneBy(['code' => $value['codeAction']]);
            if(!empty($value['codeStatus']))
                $status = $statusTypeRepository->findOneBy(['code' => $value['codeStatus']]);

            if(!empty($value['codeStatusQM']))
                $statusQM = $statusTypeRepository->findOneBy(['code' => $value['codeStatusQM']]);

            $eventActionStatus = $eventActionStatusTypeRepository->findOneBy(['event' => $event,'action' => $action]);


            if (is_null($eventActionStatus)) {
                $eventActionStatus = new EventActionStatus();
                $eventActionStatus->setEvent($event);
                $eventActionStatus->setAction($action);
            }
            if(!empty($value['codeStatus']))
                $eventActionStatus->setStatus($status);

            if(!empty($value['codeStatusQM']))
                $eventActionStatus->setStatusQm($statusQM);

            $manager->persist($eventActionStatus);
        }

        $manager->flush();
    }

    private function data():array
    {
        return [
            ['codeEvent' =>'LGT', 'codeAction' =>'LNT', 'codeStatus' =>	'ST', 'codeStatusQM'=>''],
            ['codeEvent' =>'LGT', 'codeAction' =>'TOT', 'codeStatus' =>	'ST', 'codeStatusQM'=>''],
            ['codeEvent' =>'LGT', 'codeAction' =>'OTH', 'codeStatus' =>	'ST', 'codeStatusQM'=>''],
            ['codeEvent' =>'CPC', 'codeAction' =>'COC', 'codeStatus' =>	'ST', 'codeStatusQM'=>''],
            ['codeEvent' =>'CCS', 'codeAction' =>'EDA', 'codeStatus' =>	'ST', 'codeStatusQM'=>''],
            ['codeEvent' =>'SIN', 'codeAction' =>'ICT', 'codeStatus' =>	'ST', 'codeStatusQM'=>''],
            ['codeEvent' =>'CCD', 'codeAction' =>'CER', 'codeStatus' =>	'ST', 'codeStatusQM'=>''],
            ['codeEvent' =>'COP', 'codeAction' =>'SDA', 'codeStatus' =>	'ST', 'codeStatusQM'=>''],
            ['codeEvent' =>'QEM', 'codeAction' =>'QMI', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'QEM', 'codeAction' =>'QMD', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'QEM', 'codeAction' =>'QMO', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'QEM', 'codeAction' =>'STU', 'codeStatus' =>	'',	' codeStatusQM'=>'CS'],
            ['codeEvent' =>'QEM', 'codeAction' =>'ATU', 'codeStatus' =>	'', 'codeStatusQM'=>'CS'],
            ['codeEvent' =>'QEM', 'codeAction' =>'RTU', 'codeStatus' =>	'', 'codeStatusQM'=>'CS'],
            ['codeEvent' =>'QEM', 'codeAction' =>'CTU', 'codeStatus' =>	'',	' codeStatusQM'=>'AV'],
            ['codeEvent' =>'QEM', 'codeAction' =>'FTU', 'codeStatus' =>	'',	' codeStatusQM'=>'AV'],
            ['codeEvent' =>'QEM', 'codeAction' =>'DET', 'codeStatus' =>	'',	' codeStatusQM'=>'AV'],
            ['codeEvent' =>'UPS', 'codeAction' =>'STR', 'codeStatus' =>	'BO', 'codeStatusQM'=>''],
            ['codeEvent' =>'UPS', 'codeAction' =>'END', 'codeStatus' =>	'AV', 'codeStatusQM'=>''],
            ['codeEvent' =>'CCI', 'codeAction' =>'STR', 'codeStatus' =>	'BO', 'codeStatusQM'=>''],
            ['codeEvent' =>'CCI', 'codeAction' =>'END', 'codeStatus' =>	'AV', 'codeStatusQM'=>''],
            ['codeEvent' =>'CCO', 'codeAction' =>'STR', 'codeStatus' =>	'BO', 'codeStatusQM'=>''],
            ['codeEvent' =>'CCO', 'codeAction' =>'END', 'codeStatus' =>	'AV', 'codeStatusQM'=>''],
            ['codeEvent' =>'IHA', 'codeAction' =>'STR', 'codeStatus' =>	'BO', 'codeStatusQM'=>''],
            ['codeEvent' =>'IHA', 'codeAction' =>'END', 'codeStatus' =>	'AV', 'codeStatusQM'=>''],
            ['codeEvent' =>'PKP', 'codeAction' =>'STR', 'codeStatus' =>	'CS', 'codeStatusQM'=>''],
            ['codeEvent' =>'PKP', 'codeAction' =>'PKV', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'PKP', 'codeAction' =>'PKS', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'PKP', 'codeAction' =>'PKP', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'PKP', 'codeAction' =>'END', 'codeStatus' =>	'AV', 'codeStatusQM'=>'CS'],
            ['codeEvent' =>'DRP', 'codeAction' =>'STR', 'codeStatus' =>	'CS', 'codeStatusQM'=>''],
            ['codeEvent' =>'DRP', 'codeAction' =>'DRV', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'DRP', 'codeAction' =>'DRC', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'DRP', 'codeAction' =>'END', 'codeStatus' =>	'AV', 'codeStatusQM'=>'CS'],
            ['codeEvent' =>'SHP', 'codeAction' =>'STR', 'codeStatus' =>	'CS', 'codeStatusQM'=>''],
            ['codeEvent' =>'SHP', 'codeAction' =>'SHQ', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'SHP', 'codeAction' =>'SHS', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'SHP', 'codeAction' =>'SHT', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'SHP', 'codeAction' =>'SHC', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'SHP', 'codeAction' =>'SHI', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'SHP', 'codeAction' =>'SHP', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'SHP', 'codeAction' =>'SHM', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'SHP', 'codeAction' =>'END', 'codeStatus' =>	'AV', 'codeStatusQM'=>'CS'],
            ['codeEvent' =>'ROP', 'codeAction' =>'STR', 'codeStatus' =>	'BA', 'codeStatusQM'=>''],
            ['codeEvent' =>'ROP', 'codeAction' =>'END', 'codeStatus' =>	'AV', 'codeStatusQM'=>''],
            ['codeEvent' =>'SPM', 'codeAction' =>'STR', 'codeStatus' =>	'BO', 'codeStatusQM'=>''],
            ['codeEvent' =>'SPM', 'codeAction' =>'END', 'codeStatus' =>	'AV', 'codeStatusQM'=>''],
            ['codeEvent' =>'RSI', 'codeAction' =>'STR', 'codeStatus' =>	'BA', 'codeStatusQM'=>''],
            ['codeEvent' =>'RSI', 'codeAction' =>'END', 'codeStatus' =>	'AV', 'codeStatusQM'=>''],
            ['codeEvent' =>'RSU', 'codeAction' =>'STR', 'codeStatus' =>	'BA', 'codeStatusQM'=>''],
            ['codeEvent' =>'RSU', 'codeAction' =>'END', 'codeStatus' =>	'AV', 'codeStatusQM'=>''],
            ['codeEvent' =>'KDP', 'codeAction' =>'STR', 'codeStatus' =>	'CS', 'codeStatusQM'=>''],
            ['codeEvent' =>'KDP', 'codeAction' =>'ERL', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'KDP', 'codeAction' =>'PRC', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'KDP', 'codeAction' =>'PRT', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'KDP', 'codeAction' =>'STV', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'KDP', 'codeAction' =>'PRL', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'KDP', 'codeAction' =>'NLP', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'KDP', 'codeAction' =>'NRP', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'KDP', 'codeAction' =>'TER', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'KDP', 'codeAction' =>'GFL', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'KDP', 'codeAction' =>'UNL', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'KDP', 'codeAction' =>'END', 'codeStatus' =>	'AV', 'codeStatusQM'=>''],
            ['codeEvent' =>'KPW', 'codeAction' =>'STR', 'codeStatus' =>	'CS', 'codeStatusQM'=>''],
            ['codeEvent' =>'KPW', 'codeAction' =>'CAI', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'KPW', 'codeAction' =>'DIS', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'KPW', 'codeAction' =>'ERL', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'KPW', 'codeAction' =>'MER', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'KPW', 'codeAction' =>'PRT', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'KPW', 'codeAction' =>'ITI', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'KPW', 'codeAction' =>'NRP', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'KPW', 'codeAction' =>'NGP', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'KPW', 'codeAction' =>'QUS', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'KPW', 'codeAction' =>'SDS', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'KPW', 'codeAction' =>'TER', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'KPW', 'codeAction' =>'GFL', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'KPW', 'codeAction' =>'UNL', 'codeStatus' =>	'', 'codeStatusQM'=>''],
            ['codeEvent' =>'KPW', 'codeAction' =>'END', 'codeStatus' =>	'AV', 'codeStatusQM'=>'']

        ];
    }



    public static function getGroups(): array
    {
        return ['1.0.0'];
    }

    public function getDependencies(): array
    {
        return [
            ActionFixtures::class,
            EventFixtures::class,
            StatusFixtures::class
        ];
    }
}