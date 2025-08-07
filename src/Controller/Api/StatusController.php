<?php

namespace App\Controller\Api;


use App\Entity\Status;
use App\Form\StatusType;

use App\Repository\StatusRepository;
use App\Schemas\Status\StatusResourseResponse;
use App\Schemas\Status\StatusCollectionResponse;
use Experteam\ApiBaseBundle\Schemas\ErrorResponse;
use Experteam\ApiBaseBundle\Schemas\FailResponse;
use Experteam\ApiCrudBundle\Controller\BaseController;
use Experteam\ApiCrudBundle\Service\Paginator\Paginator;
use FOS\RestBundle\Controller\Annotations as Rest;
use Nelmio\ApiDocBundle\Annotation\Model;
use Nelmio\ApiDocBundle\Annotation\Security;
use OpenApi\Annotations as OA;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\ParamConverter;
use Symfony\Component\HttpFoundation\Request;

/**
 * @OA\Tag(name="Status")
 * @Rest\Route(path="/statuses")
 */
class StatusController extends BaseController
{
    /**
     * Retrieves the collection of Status resources.
     *
     * @Security(name="Bearer")
     * @IsGranted("ROLE_EVENTS_STATUSES_GET_ALL", message="Forbidden", statusCode=403)
     *
     * @Rest\Get()
     * @OA\Parameter(name="limit", in="query", @OA\Schema(type="integer", default=Paginator::LIMIT_DEFAULT), description="The collection limit number.")
     * @OA\Parameter(name="offset", in="query", @OA\Schema(type="integer", default="0"), description="The collection offset number.")
     * @OA\Parameter(name="order", in="query", example={"id": "asc"}, style="deepObject", @OA\Schema(type="object", @OA\AdditionalProperties(type="string")), description="The collection order by fields. Format: { ""order""=""asc""|""desc"" }")
     * @OA\Parameter(name="locale", in="query" ,@OA\Schema(type="string"), description="Language code.")
     * @OA\Parameter(name="code", in="query", @OA\Schema(type="string"), description="Status code.")
     *
     *
     * @Rest\View(serializerGroups={"read"}, serializerEnableMaxDepthChecks=true)
     * @OA\Response(response=200, @Model(type=StatusCollectionResponse::class), description="Status collection response.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param Request $request
     * @param StatusRepository $statusRepository
     * @return array
     */
    public function index(Request $request, StatusRepository $statusRepository): array
    {
        $criteria = [];

        if ($request->query->has('code')) {
            $criteria['code'] = $request->query->get('code');
        }

        return $this->paginator->paginate('statuses', $request, $statusRepository, $criteria);
    }


    /**
     * Retrieves a Status resource.
     *
     * @Security(name="Bearer")
     * @IsGranted("ROLE_EVENTS_STATUSES_GET", message="Forbidden", statusCode=403)
     *
     * @Rest\Get(path="/{id}", requirements={"id"="\d+"})
     * @OA\Parameter(name="id", in="path", @OA\Schema(type="integer"), description="Status id.")
     * @OA\Parameter(name="locale", in="query" ,@OA\Schema(type="string"), description="Language code.")
     * @ParamConverter("id", class="App\Entity\Status", options={"repository_method" = "findTranslatedById"})
     *
     * @Rest\View(serializerGroups={"read"}, serializerEnableMaxDepthChecks=true)
     * @OA\Response(response=200, @Model(type=StatusResourseResponse::class), description="Status resource response.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param Status $status
     * @return array
     */
    public function show(Status $status): array
    {
        return ['status' => $status];
    }

    /**
     * Replaces a Status resource.
     *
     * @Security(name="Bearer")
     * @IsGranted("ROLE_EVENTS_STATUSES_UPDATE", message="Forbidden", statusCode=403)
     *
     * @Rest\Put(path="/{id}", requirements={"id"="\d+"})
     * @OA\Parameter(name="id", in="path", @OA\Schema(type="integer"), description="Status id.")
     * @OA\RequestBody(@Model(type=Status::class, groups={"write"}), description="The new Status resource.")
     *
     * @Rest\View(serializerGroups={"read"}, serializerEnableMaxDepthChecks=true)
     * @OA\Response(response=200, @Model(type=StatusResourseResponse::class), description="Status resource response.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param Request $request
     * @param Status $status
     * @return array
     */
    public function edit(Request $request, Status $status): array
    {
        return $this->save(StatusType::class, $status, $this->jsonDecode($request->getContent()));
    }


}