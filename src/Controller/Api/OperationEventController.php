<?php

namespace App\Controller\Api;

use App\Entity\Action;
use App\Entity\Event;
use App\Entity\EventActionStatus;
use App\Entity\Module;
use App\Entity\ModuleHistory;
use App\Entity\Status;
use App\Message\ModuleHistoryMessage;
use App\Schemas\OperationEvent\OperationEventInput;
use App\Schemas\OperationEvent\OperationEventStartInput;
use App\Schemas\OperationEvent\OperationEventEndInput;
use App\Schemas\OperationEvent\OperationEventResourseResponse;

use App\Service\RedisData\RedisDataInterface;
use Experteam\ApiBaseBundle\Schemas\ErrorResponse;
use Experteam\ApiBaseBundle\Schemas\FailResponse;
use Experteam\ApiBaseBundle\Security\User;
use Experteam\ApiCrudBundle\Controller\BaseController;
use FOS\RestBundle\Controller\Annotations as Rest;
use Nelmio\ApiDocBundle\Annotation\Model;
use Nelmio\ApiDocBundle\Annotation\Security;
use OpenApi\Annotations as OA;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use DateTime;
use DateTimeZone;
use Symfony\Component\Serializer\SerializerInterface;


/**
 * @OA\Tag(name="Operation Event")
 * @Rest\Route(path="/operation-events")
 */
class OperationEventController extends BaseController
{


    const MODULE_TYPE =[
        '1'=>['name'=>'CRA','eventCode'=>''],
        '2'=>['name'=>'Pre-Work','eventCode'=>'KPW'],
        '3'=>['name'=>'Drop-off','eventCode'=>'KDP'],
        '4'=>['name'=>'Locker','eventCode'=>''],
    ];

    const DATETIME_FORMAT = 'Y-m-d H:i:s';


    /**
     * Creates a Events resource.
     *
     * @Security(name="Bearer")
     * @IsGranted("ROLE_EVENTS_OPERATION_EVENTS_POST", message="Forbidden", statusCode=403)
     *
     * @Rest\Post()
     * @OA\RequestBody(@Model(type=OperationEventInput::class), description="The new Event resource.")
     *
     * @Rest\View(serializerGroups={"read"}, serializerEnableMaxDepthChecks=true)
     * @OA\Response(response=200, @Model(type=OperationEventResourseResponse::class), description="Event resource created.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param Request $request
     * @param RedisDataInterface $redisData
     * @param SerializerInterface $serializer
     * @return array
     */
    public function new(Request $request,RedisDataInterface $redisData, SerializerInterface $serializer): array
    {
        /** @var User $user */
        $user = $this->getUser();
        $session = $user->getSession();
        if (is_null($session))
            throw new BadRequestHttpException('There is no active session.');

        $installation =  $redisData->getInstallation($session['installation_id']);
        $location =  $redisData->getLocation($session['location_id']);
        $gmtOffset = $location->gmt_offset;
        $queueManagerEnabled = $location->queue_manager_enabled;
        $now = date_create('now', new DateTimeZone($location->gmt_offset));
        $eventBegin = $now->format(self::DATETIME_FORMAT);

        /* @var OperationEventInput $input */
        $input = $this->requestUtil->validate($request->getContent(), OperationEventInput::class);
        $entityManager = $this->getDoctrine()->getManager();

        /** @var Module $module */
        $module = $entityManager->getRepository(Module::class)->findOneBy(['installationId' => $session['installation_id']]);
        if (is_null($module)) {
            $module = new Module();
        }
        /** @var EventActionStatus $eventActionStatus*/
        $eventActionStatus = $entityManager->getRepository(EventActionStatus::class)->findOneByEventActionStatus($input->eventCode,$input->actionCode);

        if(is_null($eventActionStatus))
            throw new BadRequestHttpException('NotFound eventCode: '.$input->eventCode. ' and actionCode: '.$input->actionCode);

        /** @var Event $event */
        $event = $entityManager->getRepository(Event::class)->find($eventActionStatus->getEvent()->getId());

        /** @var Action $action */
        $action = $entityManager->getRepository(Action::class)->find($eventActionStatus->getAction()->getId());

        /** @var Status $status */
        if($queueManagerEnabled)
            if(!is_null($eventActionStatus->getStatusQm()))
                $status = $entityManager->getRepository(Status::class)->find($eventActionStatus->getStatusQm()->getId());
            else
                $status= null;
        else
            if(!is_null($eventActionStatus->getStatusQm()))
                $status = $entityManager->getRepository(Status::class)->find($eventActionStatus->getStatus()->getId());
            else
                $status= null;

        $module->setCompanyCountryId($session['company_country_id']);
        $module->setLocationId($session['location_id']);
        $module->setInstallationId($session['installation_id']);
        $module->setSystemId($installation->system_id);
        $module->setLastUserId($session['user_id']);
        $module->setEvent($event);
        $module->setAction($action);
        $module->setStatus($status);

        $entityManager->persist($module);

        $this->history($serializer,$module,$input->eventCode, $input->actionCode,$eventBegin, $eventBegin,true, $gmtOffset,$queueManagerEnabled);

        $entityManager->flush();

        return ['module'=>$module];
    }

    /**
     * Creates a Events resource.
     *
     * @Security(name="Bearer")
     * @IsGranted("ROLE_EVENTS_OPERATION_EVENTS_POST", message="Forbidden", statusCode=403)
     *
     * @Rest\Post(path="/start")
     * @OA\RequestBody(@Model(type=OperationEventStartInput::class), description="The new Event resource.")
     *
     * @Rest\View(serializerGroups={"read"}, serializerEnableMaxDepthChecks=true)
     * @OA\Response(response=200, @Model(type=OperationEventResourseResponse::class), description="Event resource created.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param Request $request
     * @param RedisDataInterface $redisData
     * @param SerializerInterface $serializer
     * @return array
     */
    public function start(Request $request, RedisDataInterface $redisData, SerializerInterface $serializer): array
    {

        /** @var User $user */
        $user = $this->getUser();
        $session = $user->getSession();
        $input=[];
        if (is_null($session))
            throw new BadRequestHttpException('There is no active session.');

        $installation =  $redisData->getInstallation($session['installation_id']);
        $location =  $redisData->getLocation($session['location_id']);
        $gmtOffset = $location->gmt_offset;
        $queueManagerEnabled = $location->queue_manager_enabled;
        $now = date_create('now', new DateTimeZone($location->gmt_offset));
        $eventBegin = $now->format(self::DATETIME_FORMAT);
        if(!in_array($installation->system_id,[2,3])){
            /* @var OperationEventStartInput $input */
            $input = $this->requestUtil->validate($request->getContent(), OperationEventStartInput::class);
        }

        $eventCode = self::MODULE_TYPE[$installation->system_id]['eventCode'];
        if(empty($eventCode))
            $eventCode = $input->eventCode;

        $entityManager = $this->getDoctrine()->getManager();

        /** @var Module $module */
        $module = $entityManager->getRepository(Module::class)->findOneBy(['installationId' => $session['installation_id']]);
        if (is_null($module)) {
            $module = new Module();
        }else{
            if($module->getAction()->getCode()=='STR')
                $this->history($serializer,$module,$eventCode,'END',$eventBegin, $eventBegin,false, $gmtOffset,$queueManagerEnabled);
        }

        /** @var EventActionStatus $eventActionStatus*/
        $eventActionStatus = $entityManager->getRepository(EventActionStatus::class)->findOneByEventActionStatus($eventCode,'STR');

        if(is_null($eventActionStatus))
            throw new BadRequestHttpException('NotFound eventCode: '.$eventCode);

        /** @var Event $event */
        $event = $entityManager->getRepository(Event::class)->find($eventActionStatus->getEvent()->getId());

        /** @var Action $action */
        $action = $entityManager->getRepository(Action::class)->find($eventActionStatus->getAction()->getId());

        /** @var Status $status */
        $status = $entityManager->getRepository(Status::class)->find($eventActionStatus->getStatus()->getId());


        $module->setCompanyCountryId($session['company_country_id']);
        $module->setLocationId($session['location_id']);
        $module->setInstallationId($session['installation_id']);
        $module->setSystemId($installation->system_id);
        $module->setLastUserId($session['user_id']);
        $module->setEvent($event);
        $module->setAction($action);
        $module->setStatus($status);

        $entityManager->persist($module);

        $this->history($serializer,$module,$eventCode,'STR',$eventBegin, $eventBegin,true, $gmtOffset,$queueManagerEnabled);

        $entityManager->flush();


        return ['module'=>$module];
    }


    /**
     * Creates Events resource.
     *
     * @Security(name="Bearer")
     * @IsGranted("ROLE_EVENTS_OPERATION_EVENTS_POST", message="Forbidden", statusCode=403)
     *
     * @Rest\Post(path="/end")
     * @OA\RequestBody(@Model(type=OperationEventEndInput::class), description="The new Event resource.")
     *
     * @Rest\View(serializerGroups={"read"}, serializerEnableMaxDepthChecks=true)
     * @OA\Response(response=200, @Model(type=OperationEventResourseResponse::class), description="Event resource created.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param Request $request
     * @param RedisDataInterface $redisData
     * @param SerializerInterface $serializer
     * @return array
     */
    public function end(Request $request, RedisDataInterface $redisData, SerializerInterface $serializer): array
    {
        /** @var User $user */
        $user = $this->getUser();
        $session = $user->getSession();
        if (is_null($session))
            throw new BadRequestHttpException('There is no active session.');

        $installation =  $redisData->getInstallation($session['installation_id']);
        $location =  $redisData->getLocation($session['location_id']);
        $gmtOffset =$location->gmt_offset;
        $queueManagerEnabled = $location->queue_manager_enabled;

        $now = date_create('now', new DateTimeZone($location->gmt_offset));
        $eventBegin = $now->format(self::DATETIME_FORMAT);

        /* @var OperationEventEndInput $input */
        $input = $this->requestUtil->validate($request->getContent(), OperationEventEndInput::class);

        $entityManager = $this->getDoctrine()->getManager();

        /** @var Module $module */
        $module = $entityManager->getRepository(Module::class)->findOneBy(['installationId' => $session['installation_id']]);

        if (is_null($module))
            throw new BadRequestHttpException('Module NotFound');


        if($module->getAction()->getCode()!='STR')
            throw new BadRequestHttpException('Module does not have a start event');

        /* todo verificar para counter eventCode */

        $eventCode = self::MODULE_TYPE[$installation->system_id]['eventCode'];
        if(empty($eventCode))
            $eventCode = $module->getEvent()->getCode();

        $this->validateEventActions($eventCode,$input);

        foreach ($input->eventActions as $eventAction){

            $this->history($serializer,$module,$eventCode,$eventAction->code,$eventAction->eventBegin, $eventAction->eventFinish,$eventAction->success, $gmtOffset,$queueManagerEnabled);
        }

        /** @var EventActionStatus $eventActionStatus*/
        $eventActionStatus = $entityManager->getRepository(EventActionStatus::class)->findOneByEventActionStatus($eventCode,'END');

        if(is_null($eventActionStatus))
            throw new BadRequestHttpException('NotFound eventCode: '.$eventCode);

        /** @var Event $event */
        $event = $entityManager->getRepository(Event::class)->find($eventActionStatus->getEvent()->getId());

        /** @var Action $action */
        $action = $entityManager->getRepository(Action::class)->find($eventActionStatus->getAction()->getId());

        /** @var Status $status */
        if($queueManagerEnabled)
            if(!is_null($eventActionStatus->getStatusQm()))
                $status = $entityManager->getRepository(Status::class)->find($eventActionStatus->getStatusQm()->getId());
            else
                $status= null;
        else
            if(!is_null($eventActionStatus->getStatusQm()))
                $status = $entityManager->getRepository(Status::class)->find($eventActionStatus->getStatus()->getId());
            else
                $status= null;


        $module->setCompanyCountryId($session['company_country_id']);
        $module->setLocationId($session['location_id']);
        $module->setInstallationId($session['installation_id']);
        $module->setSystemId($installation->system_id);
        $module->setLastUserId($session['user_id']);
        $module->setEvent($event);
        $module->setAction($action);
        $module->setStatus($status);
        $module->setStartAvailable(null);
        $module->setAvailableForTurn(true);

        $entityManager->persist($module);

        $this->history($serializer,$module,$eventCode,'END',$eventBegin, $eventBegin,true, $gmtOffset, $queueManagerEnabled);

        $entityManager->flush();

        return ['module'=>$module];
    }

    /**
     * @param string $eventCode
     * @param object $eventActions
     * @return void
     */
    protected function validateEventActions(string $eventCode,object $eventActions){
        $entityManager = $this->getDoctrine()->getManager();
        foreach ($eventActions->eventActions as $eventAction){
            /** @var EventActionStatus $eventActionStatus*/

            $eventActionStatus = $entityManager->getRepository(EventActionStatus::class)->findOneByEventActionStatus($eventCode, $eventAction->code);

            if(is_null($eventActionStatus))
                throw new BadRequestHttpException('NotFound Action code :'.$eventAction->code);
        }
    }

    /**
     * @param SerializerInterface $serializer
     * @param Module $module
     * @param string $eventCode
     * @param string $actionCode
     * @param string $eventDateBegin
     * @param string $eventDateFinish
     * @param bool $success
     * @param string $gmtOffset
     * @param bool $queueManagerEnabled
     * @return void
     */

    protected function history(SerializerInterface $serializer, Module $module, string $eventCode, string $actionCode, string $eventDateBegin, string $eventDateFinish, bool $success,string $gmtOffset, bool $queueManagerEnabled)
    {

        $moduleHistory = new ModuleHistory();
        $entityManager = $this->getDoctrine()->getManager();
        $now = date_create('now', new DateTimeZone($gmtOffset));

        $eventBegin = DateTime::createFromFormat(
            self::DATETIME_FORMAT,
            $eventDateBegin,
            new DateTimeZone($gmtOffset)
        );
        $eventFinish = DateTime::createFromFormat(
            self::DATETIME_FORMAT,
            $eventDateFinish,
            new DateTimeZone($gmtOffset)
        );

        /** @var EventActionStatus $eventActionStatus*/
        $eventActionStatus = $entityManager->getRepository(EventActionStatus::class)->findOneByEventActionStatus($eventCode, $actionCode);
        if(is_null($eventActionStatus))
            throw new BadRequestHttpException('NotFound Code :'.$actionCode);

        /** @var Event $event */
        $event = $entityManager->getRepository(Event::class)->find($eventActionStatus->getEvent()->getId());

        /** @var Action $action */
        $action = $entityManager->getRepository(Action::class)->find($eventActionStatus->getAction()->getId());

        /** @var Status $status */
        if($queueManagerEnabled){
            if(!is_null($eventActionStatus->getStatusQm()))
                $status = $entityManager->getRepository(Status::class)->find($eventActionStatus->getStatusQm()->getId());
            else
                $status = null;
        }else{
            if(!is_null($eventActionStatus->getStatus()))
                $status = $entityManager->getRepository(Status::class)->find($eventActionStatus->getStatus()->getId());
            else
                $status = null;
        }

        if(!is_null($module->getTurn()))
            $moduleHistory->setTurn($module->getTurn());


        $moduleHistory->setModule($module);
        $moduleHistory->setUserId($module->getLastUserId());
        $moduleHistory->setEvent($event);
        $moduleHistory->setAction($action);
        $moduleHistory->setStatus($status);
        $moduleHistory->setActionBegin($eventBegin);
        $moduleHistory->setActionFinish($eventFinish);
        $moduleHistory->setActionSuccess($success);
        $moduleHistory->setLocalCreatedAt($now);


        $data = $serializer->serialize($moduleHistory,'json',['groups'=> ['message-history']]);
        $this->dispatchMessage(new ModuleHistoryMessage($data));

    }

}