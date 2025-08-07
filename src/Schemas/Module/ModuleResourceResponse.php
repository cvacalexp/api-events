<?php

namespace App\Schemas\Module;

use App\Entity\Module;
use Nelmio\ApiDocBundle\Annotation\Model;
use OpenApi\Annotations as OA;

class ModuleResourceResponse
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
     *         ref=@Model(type=Module::class, groups={"read","module-show"})
     *     )
     * )
     */
    public $data;
}