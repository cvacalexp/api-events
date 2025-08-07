<?php

namespace App\Controller\Api;


use App\Entity\Module;
use App\Repository\ModuleRepository;
use App\Schemas\Module\ModuleCollectionResponse;
use App\Schemas\Module\ModuleResourceResponse;
use App\Schemas\Module\ModuleAvailableResourceResponse;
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
 * @OA\Tag(name="Module")
 * @Rest\Route(path="/modules")
 */
class ModuleController extends BaseController
{
    /**
     * Retrieves the collection of Module resources.
     *
     * @Security(name="Bearer")
     * @IsGranted("ROLE_EVENTS_MODULES_GET_ALL", message="Forbidden", statusCode=403)
     *
     * @Rest\Get()
     * @OA\Parameter(name="limit", in="query", @OA\Schema(type="integer", default=Paginator::LIMIT_DEFAULT), description="The collection limit number.")
     * @OA\Parameter(name="offset", in="query", @OA\Schema(type="integer", default="0"), description="The collection offset number.")
     * @OA\Parameter(name="order", in="query", example={"id": "asc"}, style="deepObject", @OA\Schema(type="object", @OA\AdditionalProperties(type="string")), description="The collection order by fields. Format: { ""order""=""asc""|""desc"" }")
     *
     * @OA\Parameter(name="companyCountryId", in="query", @OA\Schema(type="string"), description="Company Country Id.")
     *
     *
     * @Rest\View(serializerGroups={"read"}, serializerEnableMaxDepthChecks=true)
     * @OA\Response(response=200, @Model(type=ModuleCollectionResponse::class), description="Module collection response.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param Request $request
     * @param ModuleRepository $moduleRepository
     * @return array
     */
    public function index(Request $request, ModuleRepository $moduleRepository): array
    {
        $criteria = [];

        if ($request->query->has('companyCountryId')) {
            $criteria['companyCountryId'] = $request->query->get('companyCountryId');
        }

        return $this->paginator->paginate('modules', $request, $moduleRepository, $criteria);
    }


    /**
     * Retrieves a Module resource.
     *
     * @Security(name="Bearer")
     * @IsGranted("ROLE_EVENTS_MODULES_GET", message="Forbidden", statusCode=403)
     *
     * @Rest\Get(path="/{id}", requirements={"id"="\d+"})
     * @OA\Parameter(name="id", in="path", @OA\Schema(type="integer"), description="Module id.")
     *
     * @Rest\View(serializerGroups={"read","module-show"}, serializerEnableMaxDepthChecks=true)
     * @OA\Response(response=200, @Model(type=ModuleResourceResponse::class), description="Module resource response.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param Module $module
     * @return array
     */
    public function show(Module $module): array
    {
        return ['module' => $module];
    }

    /**
     * Retrieves the collection of Module resources.
     *
     * @Security(name="AppKey")
     * @IsGranted("ROLE_EVENTS_MODULES_AVAILABLE_GET_ALL", message="Forbidden", statusCode=403)
     *
     * @Rest\Get(path="/available")
     *
     * @OA\Parameter(name="moduleType", in="query", @OA\Schema(type="string"), description="Module Type: counter, dropoff, prework")
     * @OA\Parameter(name="facilityCode", in="query", @OA\Schema(type="string"), description="Facility Code")
     *
     *
     * @Rest\View(serializerGroups={"read"}, serializerEnableMaxDepthChecks=true)
     * @OA\Response(response=200, @Model(type=ModuleAvailableResourceResponse::class), description="Module collection response.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param Request $request
     * @param ModuleRepository $moduleRepository
     * @return array
     */
    public function available(Request $request, ModuleRepository $moduleRepository): array
    {
        /* todo
            crear AppKey para eflow
            crear permiso
        */

        return ['module' => $moduleRepository];;
    }

}