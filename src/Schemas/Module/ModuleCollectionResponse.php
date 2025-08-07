<?php

namespace App\Schemas\Module;

use App\Entity\Module;
use Nelmio\ApiDocBundle\Annotation\Model;
use OpenApi\Annotations as OA;

class ModuleCollectionResponse
{
    /**
     * @OA\Property(type="string", example="success")
     */
    public $status;

    /**
     * @OA\Property(
     *     type="object",
     *     @OA\Property(
     *         property="total",
     *         type="integer"
     *     ),
     *     @OA\Property(
     *         property="modules",
     *         type="array",
     *         @OA\Items(ref=@Model(type=Module::class, groups={"read"}))
     *     )
     * )
     */
    public $data;
}