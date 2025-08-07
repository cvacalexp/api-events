<?php

namespace App\Schemas\OperationEvent;

use App\Entity\Module;
use Nelmio\ApiDocBundle\Annotation\Model;
use OpenApi\Annotations as OA;

class OperationEventResourseResponse
{
    /**
     * @OA\Property(type="string", example="success")
     */
    public $status;

    /**
     * @OA\Property(
     *     type="object",
     *     @OA\Property(
     *         property="module",
     *         ref=@Model(type=Module::class, groups={"read"})
     *     )
     * )
     */
    public $data;
}