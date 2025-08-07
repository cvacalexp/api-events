<?php

namespace App\Schemas\Module;


use Nelmio\ApiDocBundle\Annotation\Model;
use OpenApi\Annotations as OA;

class ModuleAvailableResourceResponse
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
     *         ref=@Model(type=ModuleAvailableOutput::class)
     *     )
     * )
     */
    public $data;
}