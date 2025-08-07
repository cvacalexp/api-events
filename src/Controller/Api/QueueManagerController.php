<?php

namespace App\Controller\Api;

use App\Repository\ActionRepository;
use App\Schemas\QueueManager\LoginInput;
use App\Schemas\QueueManager\LogoutInput;
use App\Schemas\QueueManager\DelegationInput;
use App\Schemas\QueueManager\LoginResourseResponse;
use App\Schemas\QueueManager\TurnResourseResponse;
use App\Schemas\QueueManager\TurnStopEventCollectionResponse;

use App\Service\ProviderContext\ProviderContextInterface;
use App\Service\ProviderContext\ProviderInterface;
use Experteam\ApiBaseBundle\Schemas\ErrorResponse;
use Experteam\ApiBaseBundle\Schemas\FailResponse;
use Experteam\ApiBaseBundle\Schemas\SuccessResponse;
use Experteam\ApiBaseBundle\Service\Param\ParamInterface;
use Experteam\ApiBaseBundle\Service\RequestUtil\RequestUtilInterface;
use Experteam\ApiCrudBundle\Controller\BaseController;
use Experteam\ApiCrudBundle\Service\Paginator\PaginatorInterface;
use Experteam\ApiCrudBundle\Service\ViolationUtil\ViolationUtilInterface;
use Experteam\ApiRedisBundle\Service\RedisClient\RedisClientInterface;
use FOS\RestBundle\Controller\Annotations as Rest;
use Nelmio\ApiDocBundle\Annotation\Model;
use Nelmio\ApiDocBundle\Annotation\Security;
use OpenApi\Annotations as OA;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Contracts\HttpClient\HttpClientInterface;


/**
 * @OA\Tag(name="Queue Manager")
 * @Rest\Route(path="/queue-manager")
 */
class QueueManagerController extends BaseController
{
    /**
     * @var ProviderInterface
     */
    private $provider;

    public function __construct(PaginatorInterface $paginator, ParamInterface $param, RequestUtilInterface $requestUtil, HttpClientInterface $httpClient,
                                ViolationUtilInterface $violator, RedisClientInterface $redisClient, ProviderContextInterface $providerContext)
    {
        parent::__construct($paginator, $param, $redisClient, $httpClient, $requestUtil, $violator);
        $this->provider = $providerContext->getProvider();
    }


    /**
     * Authentication login to Queue Manager.
     *
     * @Security(name="Bearer")
     * @IsGranted("ROLE_EVENTS_QUEUE_MANAGER", message="Forbidden", statusCode=403)
     *
     * @Rest\Post(path="/login")
     * @OA\RequestBody(@Model(type=LoginInput::class), description="The new Queue Manager resource.")
     *
     * @Rest\View(serializerGroups={"turn-read"}, serializerEnableMaxDepthChecks=true)
     * @OA\Response(response=200, @Model(type=LoginResourseResponse::class), description="Queue Manager resource created.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param Request $request
     * @return array
     */
    public function login(Request $request): array
    {

        return ['module'=>[]];
    }

    /**
     * Authentication logout to Queue Manager.
     *
     * @Security(name="Bearer")
     * @IsGranted("ROLE_EVENTS_QUEUE_MANAGER", message="Forbidden", statusCode=403)
     *
     * @Rest\Post(path="/logout")
     * @OA\RequestBody(@Model(type=LogoutInput::class), description="The new Queue Manager resource.")
     *
     * @Rest\View()
     * @OA\Response(response=200, @Model(type=SuccessResponse::class), description="Client success response.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param Request $request
     * @return array
     */
    public function logout(Request $request): array
    {

        return ['turn'=>[]];
    }

    /**
     * Creates a Start Queue Manager resource.
     *
     * @Security(name="Bearer")
     * @IsGranted("ROLE_EVENTS_QUEUE_MANAGER", message="Forbidden", statusCode=403)
     *
     * @Rest\Post(path="/turns/start")
     * @OA\RequestBody(), description="The new Queue Manager resource.")
     *
     * @Rest\View(serializerGroups={"turn-read"}, serializerEnableMaxDepthChecks=true)
     * @OA\Response(response=200, @Model(type=TurnResourseResponse::class), description="Queue Start Manager resource created.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param Request $request
     * @return array
     */
    public function start(Request $request): array
    {

        return ['turn'=>[]];
    }

    /**
     * Creates a Finish Queue Manager resource.
     *
     * @Security(name="Bearer")
     * @IsGranted("ROLE_EVENTS_QUEUE_MANAGER", message="Forbidden", statusCode=403)
     *
     * @Rest\Post(path="/turns/finish")
     * @OA\RequestBody(), description="The new Queue Manager resource.")
     *
     * @Rest\View(serializerGroups={"turn-read"}, serializerEnableMaxDepthChecks=true)
     * @OA\Response(response=200, @Model(type=TurnResourseResponse::class), description="Queue Manager Finish resource created.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param Request $request
     * @return array
     */
    public function finish(Request $request): array
    {

        return ['turn'=>[]];
    }

    /**
     * Creates a Cancel Queue Manager resource.
     *
     * @Security(name="Bearer")
     * @IsGranted("ROLE_EVENTS_QUEUE_MANAGER", message="Forbidden", statusCode=403)
     *
     * @Rest\Post(path="/turns/cancel")
     * @OA\RequestBody(), description="The new Queue Manager resource.")
     *
     * @Rest\View(serializerGroups={"turn-read"}, serializerEnableMaxDepthChecks=true)
     * @OA\Response(response=200, @Model(type=TurnResourseResponse::class), description="Queue Manager Cancel resource created.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param Request $request
     * @return array
     */
    public function cancel(Request $request): array
    {

        return ['turn'=>[]];
    }

    /**
     * Creates a Reannounce Queue Manager resource.
     *
     * @Security(name="Bearer")
     * @IsGranted("ROLE_EVENTS_QUEUE_MANAGER", message="Forbidden", statusCode=403)
     *
     * @Rest\Post(path="/turns/reannounce")
     * @OA\RequestBody(), description="The new Queue Manager resource.")
     *
     * @Rest\View(serializerGroups={"turn-read"}, serializerEnableMaxDepthChecks=true)
     * @OA\Response(response=200, @Model(type=TurnResourseResponse::class), description="Queue Manager Reannounce resource created.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param Request $request
     * @return array
     */
    public function reannounce(Request $request): array
    {

        return ['turn'=>[]];
    }

    /**
     * Creates a Recall Queue Manager resource.
     *
     * @Security(name="Bearer")
     * @IsGranted("ROLE_EVENTS_QUEUE_MANAGER", message="Forbidden", statusCode=403)
     *
     * @Rest\Post(path="/turns/recall")
     * @OA\RequestBody(), description="The new Queue Manager resource.")
     *
     * @Rest\View(serializerGroups={"turn-read"}, serializerEnableMaxDepthChecks=true)
     * @OA\Response(response=200, @Model(type=TurnResourseResponse::class), description="Queue Manager Recall resource created.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param Request $request
     * @return array
     */
    public function recall(Request $request): array
    {

        return ['turn'=>[]];
    }

    /**
     * Creates a Information Queue Manager resource.
     *
     * @Security(name="Bearer")
     * @IsGranted("ROLE_EVENTS_QUEUE_MANAGER", message="Forbidden", statusCode=403)
     *
     * @Rest\Post(path="/turns/information")
     * @OA\RequestBody(), description="The new Queue Manager resource.")
     *
     * @Rest\View(serializerGroups={"turn-read"}, serializerEnableMaxDepthChecks=true)
     * @OA\Response(response=200, @Model(type=TurnResourseResponse::class), description="Queue Manager Information resource created.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param Request $request
     * @return array
     */
    public function information(Request $request): array
    {

        return ['turn'=>[]];
    }

    /**
     * Creates Delegation Queue Manager resource.
     *
     * @Security(name="Bearer")
     * @IsGranted("ROLE_EVENTS_QUEUE_MANAGER", message="Forbidden", statusCode=403)
     *
     * @Rest\Post(path="/turns/delegation")
     * @OA\RequestBody(@Model(type=DelegationInput::class), description="The new Queue Manager resource.")
     *
     * @Rest\View(serializerGroups={"turn-read"}, serializerEnableMaxDepthChecks=true)
     * @OA\Response(response=200, @Model(type=TurnResourseResponse::class), description="Queue Manager Delegation resource created.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param Request $request
     * @return array
     */
    public function delegation(Request $request): array
    {

        return ['turn'=>[]];
    }

    /**
     * Retrieves the collection of Stop Event Actions resources.
     *
     * @Security(name="Bearer")
     * @IsGranted("ROLE_EVENTS_QUEUE_MANAGER", message="Forbidden", statusCode=403)
     *
     * @Rest\Get(path="/turns/stop-event-actions")
     * @OA\Parameter(name="eventCode", in="query", @OA\Schema(type="string"), description="Event Code")
     *
     *
     * @Rest\View(serializerGroups={"turn-read-stop-event"}, serializerEnableMaxDepthChecks=true)
     * @OA\Response(response=200, @Model(type=TurnStopEventCollectionResponse::class), description="Stop Event Actions collection response.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param Request $request
     * @param ActionRepository $actionRepository
     * @return array
     */
    public function stopEvent(Request $request, ActionRepository  $actionRepository): array
    {
        return ['eventActions' => []];
    }

}