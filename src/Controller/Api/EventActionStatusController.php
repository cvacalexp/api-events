<?php

namespace App\Controller\Api;

use App\Entity\EventActionStatus;
use App\Form\EventActionStatusType;
use App\Repository\EventActionStatusRepository;
use App\Schemas\EventActionStatus\EventActionStatusCollectionResponse;
use App\Schemas\EventActionStatus\EventActionStatusResourseResponse;
use Experteam\ApiBaseBundle\Schemas\ErrorResponse;
use Experteam\ApiBaseBundle\Schemas\FailResponse;
use Experteam\ApiCrudBundle\Controller\BaseController;
use Experteam\ApiCrudBundle\Service\Paginator\Paginator;
use FOS\RestBundle\Controller\Annotations as Rest;
use Nelmio\ApiDocBundle\Annotation\Model;
use Nelmio\ApiDocBundle\Annotation\Security;
use OpenApi\Annotations as OA;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Component\HttpFoundation\Request;

/**
 * @OA\Tag(name="Event action status")
 * @Rest\Route(path="/event-action-statuses")
 */
class EventActionStatusController extends BaseController
{
    /**
     * Retrieves the collection of Action resources.
     *
     * @Security(name="Bearer")
     * @IsGranted("ROLE_EVENTS_EVENT_ACTION_STATUSES_GET_ALL", message="Forbidden", statusCode=403)
     *
     * @Rest\Get()
     * @OA\Parameter(name="limit", in="query", @OA\Schema(type="integer", default=Paginator::LIMIT_DEFAULT), description="The collection limit number.")
     * @OA\Parameter(name="offset", in="query", @OA\Schema(type="integer", default="0"), description="The collection offset number.")
     * @OA\Parameter(name="order", in="query", example={"id": "asc"}, style="deepObject", @OA\Schema(type="object", @OA\AdditionalProperties(type="string")), description="The collection order by fields. Format: { ""order""=""asc""|""desc"" }")
     *
     *
     *
     * @Rest\View(serializerGroups={"read"}, serializerEnableMaxDepthChecks=true)
     * @OA\Response(response=200, @Model(type=EventActionStatusCollectionResponse::class), description="Action collection response.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param Request $request
     * @param EventActionStatusRepository $eventActionStatusRepository
     * @return array
     */
    public function index(Request $request, EventActionStatusRepository $eventActionStatusRepository): array
    {
        $criteria = [];
        return $this->paginator->paginate('eventActionStatuses', $request, $eventActionStatusRepository, $criteria);
    }

    /**
     * Creates a EventActionStatus resource.
     *
     * @Security(name="Bearer")
     * @IsGranted("ROLE_EVENTS_EVENT_ACTION_STATUSES_POST", message="Forbidden", statusCode=403)
     *
     * @Rest\Post()
     * @OA\RequestBody(@Model(type=EventActionStatus::class, groups={"new"}), description="The new EventActionStatus resource.")
     *
     * @Rest\View(serializerGroups={"read"}, serializerEnableMaxDepthChecks=true)
     * @OA\Response(response=200, @Model(type=EventActionStatusResourseResponse::class), description="EventActionStatus resource created.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param Request $request
     * @return array
     */
    public function new(Request $request): array
    {
        return $this->save(EventActionStatusType::class, new EventActionStatus(), $this->jsonDecode($request->getContent()));
    }

    /**
     * Retrieves a EventActionStatus resource.
     *
     * @Security(name="Bearer")
     * @IsGranted("ROLE_EVENTS_EVENT_ACTION_STATUSES_GET", message="Forbidden", statusCode=403)
     *
     * @Rest\Get(path="/{id}", requirements={"id"="\d+"})
     * @OA\Parameter(name="id", in="path", @OA\Schema(type="integer"), description="Status id.")
     *
     * @Rest\View(serializerGroups={"read"}, serializerEnableMaxDepthChecks=true)
     * @OA\Response(response=200, @Model(type=EventActionStatusResourseResponse::class), description="EventActionStatus resource response.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param EventActionStatus $eventActionStatus
     * @return array
     */
    public function show(EventActionStatus $eventActionStatus): array
    {
        return ['eventActionStatus' => $eventActionStatus];
    }

    /**
     * Replaces a EventActionStatus resource.
     *
     * @Security(name="Bearer")
     * @IsGranted("ROLE_EVENTS_EVENT_ACTION_STATUSES_UPDATE", message="Forbidden", statusCode=403)
     *
     * @Rest\Put(path="/{id}", requirements={"id"="\d+"})
     * @OA\Parameter(name="id", in="path", @OA\Schema(type="integer"), description="Status id.")
     * @OA\RequestBody(@Model(type=EventActionStatus::class, groups={"write"}), description="The new Action resource.")
     *
     * @Rest\View(serializerGroups={"read"}, serializerEnableMaxDepthChecks=true)
     * @OA\Response(response=200, @Model(type=EventActionStatusResourseResponse::class), description="EventActionStatus resource response.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param Request $request
     * @param EventActionStatus $eventActionStatus
     * @return array
     */
    public function edit(Request $request, EventActionStatus $eventActionStatus): array
    {
        return $this->save(EventActionStatusType::class, $eventActionStatus, $this->jsonDecode($request->getContent()));
    }


}