<?php

namespace App\Schemas\Action;

use App\Entity\Action;
use Nelmio\ApiDocBundle\Annotation\Model;
use OpenApi\Annotations as OA;

class ActionResourseResponse
{
    /**
     * @OA\Property(type="string", example="success")
     */
    public $status;

    /**
     * @OA\Property(
     *     type="object",
     *     @OA\Property(
     *         property="action",
     *         ref=@Model(type=Action::class, groups={"read"})
     *     )
     * )
     */
    public $data;
}