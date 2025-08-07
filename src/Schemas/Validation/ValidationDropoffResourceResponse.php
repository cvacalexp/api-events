<?php

namespace App\Schemas\Validation;


use Nelmio\ApiDocBundle\Annotation\Model;
use OpenApi\Annotations as OA;

class ValidationDropoffResourceResponse
{
    /**
     * @OA\Property(type="string", example="success")
     */
    public $status;

    /**
     * @OA\Property(
     *     type="object",
     *     @OA\Property(
     *         property="validationDropoff",
     *         ref=@Model(type=ValidationDropoffOutput::class)
     *     )
     * )
     */
    public $data;
}