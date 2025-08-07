<?php

namespace App\Schemas\Validation;


use Nelmio\ApiDocBundle\Annotation\Model;
use OpenApi\Annotations as OA;

class ValidationPickupResourceResponse
{
    /**
     * @OA\Property(type="string", example="success")
     */
    public $status;

    /**
     * @OA\Property(
     *     type="object",
     *     @OA\Property(
     *         property="validationPickup",
     *         ref=@Model(type=ValidationPickupOutput::class)
     *     )
     * )
     */
    public $data;
}