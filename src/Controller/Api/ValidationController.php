<?php

namespace App\Controller\Api;


use App\Repository\ModuleRepository;
use App\Schemas\Validation\ValidationDropoffResourceResponse;
use App\Schemas\Validation\ValidationPickupResourceResponse;
use Experteam\ApiBaseBundle\Schemas\ErrorResponse;
use Experteam\ApiBaseBundle\Schemas\FailResponse;
use Experteam\ApiCrudBundle\Controller\BaseController;
use FOS\RestBundle\Controller\Annotations as Rest;
use Nelmio\ApiDocBundle\Annotation\Model;
use Nelmio\ApiDocBundle\Annotation\Security;
use OpenApi\Annotations as OA;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Component\HttpFoundation\Request;

/**
 * @OA\Tag(name="Validation")
 * @Rest\Route(path="/validations")
 */
class ValidationController extends BaseController
{

    /**
     * Retrieves the collection of Module resources.
     *
     * @Security(name="Bearer")
     * @IsGranted("ROLE_EVENTS_MODULES_GET_ALL", message="Forbidden", statusCode=403)
     *
     * @Rest\Get(path="/pickup")
     *
     * @OA\Parameter(name="shipmentTrackingNumber", in="query", @OA\Schema(type="string"), description="Shipment TrackingNumber")
     *
     *
     * @Rest\View(serializerGroups={"read"}, serializerEnableMaxDepthChecks=true)
     * @OA\Response(response=200, @Model(type=ValidationPickupResourceResponse::class), description="Module collection response.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param Request $request
     * @param ModuleRepository $moduleRepository
     * @return array
     */
    public function pickup(Request $request, ModuleRepository $moduleRepository): array
    {
        /* todo
            crear AppKey para eflow
            crear permiso
        */

        return ['module' => $moduleRepository];;
    }

    /**
     * Retrieves the collection of Module resources.
     *
     * @Security(name="Bearer")
     * @IsGranted("ROLE_EVENTS_MODULES_GET_ALL", message="Forbidden", statusCode=403)
     *
     * @Rest\Get(path="/dropoff")
     *
     * @OA\Parameter(name="shipmentTrackingNumber", in="query", @OA\Schema(type="string"), description="shipmentTrackingNumber")
     * @OA\Parameter(name="qrCode", in="query", @OA\Schema(type="string"), description="qr Code")
     *
     *
     * @Rest\View(serializerGroups={"read"}, serializerEnableMaxDepthChecks=true)
     * @OA\Response(response=200, @Model(type=ValidationDropoffResourceResponse::class), description="Module collection response.")
     * @OA\Response(response=400, @Model(type=FailResponse::class), description="Client error response.")
     * @OA\Response(response=500, @Model(type=ErrorResponse::class), description="Server error response.")
     *
     * @param Request $request
     * @param ModuleRepository $moduleRepository
     * @return array
     */
    public function dropoff(Request $request, ModuleRepository $moduleRepository): array
    {
        /* todo
            crear AppKey para eflow
            crear permiso
        */

        return ['module' => $moduleRepository];;
    }

}