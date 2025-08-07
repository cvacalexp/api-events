<?php

namespace App\DataFixtures\v1_0_0;

use App\Entity\Delegation;
use App\Entity\DelegationType;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class DelegationFixtures extends Fixture implements FixtureGroupInterface, DependentFixtureInterface
{

    /**
     * @var HttpClientInterface
     */
    private $httpClient;

    /**
     * @var ParameterBagInterface
     */

    private $parameterBag;

    /**
     * @var ConsoleOutput
     */

    private $output;

    public function __construct( HttpClientInterface $httpClient, ParameterBagInterface $parameterBag){

        $this->httpClient = $httpClient;
        $this->parameterBag = $parameterBag;
        $this->output = new ConsoleOutput();
    }


    /**
     * @param ObjectManager $manager
     */
    public function load(ObjectManager $manager)
    {

        $delegationTypeRepository = $manager->getRepository(DelegationType::class);
        $delegationRepository = $manager->getRepository(Delegation::class);



        foreach ($this->data() as $value) {

            $location = $this->location($value['facilityCode']);
            if (empty($location))
                continue;

            $delegationType = $delegationTypeRepository->findOneBy(['code' => $value['delegationTypeCode']]);

            $delegation = $delegationRepository->findOneBy(
                [
                    'delegationType' => $delegationType,
                    'locationId' => $location['location']['id'],
                    'lineIdentifier'=>$value['lineIdentifier'],
                    'sectionIdentifier'=>$value['sectionIdentifier']
                    ]);


            if (is_null($delegation)) {
                $delegation = new Delegation();
            }
            $delegation->setLocationId($location['location']['id']);
            $delegation->setLineIdentifier($value['lineIdentifier']);
            $delegation->setSectionIdentifier($value['sectionIdentifier']);
            $delegation->setDelegationType($delegationType);

            $manager->persist($delegation);
        }

        $manager->flush();
    }

    private function data():array
    {
        return [
            ['delegationTypeCode' =>'CNT','facilityCode' =>'AHM', 'lineIdentifier' =>'31', 'sectionIdentifier' => '1'],
            ['delegationTypeCode' =>'DPR','facilityCode' =>'AHM', 'lineIdentifier' =>'50', 'sectionIdentifier' => '9'],
            ['delegationTypeCode' =>'CNT','facilityCode' =>'ZYJ', 'lineIdentifier' =>'31', 'sectionIdentifier' => '2'],
            ['delegationTypeCode' =>'DPR','facilityCode' =>'ZYJ', 'lineIdentifier' =>'50', 'sectionIdentifier' => '27'],
            ['delegationTypeCode' =>'CNT','facilityCode' =>'AJB', 'lineIdentifier' =>'31', 'sectionIdentifier' => '5'],
            ['delegationTypeCode' =>'DPR','facilityCode' =>'AJB', 'lineIdentifier' =>'50', 'sectionIdentifier' => '13'],
            ['delegationTypeCode' =>'CNT','facilityCode' =>'TUY', 'lineIdentifier' =>'31', 'sectionIdentifier' => '7'],
            ['delegationTypeCode' =>'DPR','facilityCode' =>'TUY', 'lineIdentifier' =>'50', 'sectionIdentifier' => '19']
        ];
    }

    private function location($facilityCode){

        try {
            $response = $this->httpClient->request(
                'GET',
                $this->parameterBag->get('app.apis.companies.url.locations'), [
                'headers' => ['AppKey'=> $this->parameterBag->get('app.appkey.master')],
                'query' => [
                    'company_country_id' => 1,
                    'facility_code' => $facilityCode
                ]
            ])->toArray(false);

            return ['location'=>$response['data']['locations'][0]];

        } catch (\Throwable  $e) {
            $this->output->writeln('<error> not found location in Api Companies.</error>');
            return [];
        }

    }



    public static function getGroups(): array
    {
        return ['1.0.0'];
    }

    public function getDependencies(): array
    {
        return [
            DelegationTypeFixtures::class

        ];
    }
}