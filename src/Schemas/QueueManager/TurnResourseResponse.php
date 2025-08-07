<?php

namespace App\Schemas\QueueManager;

use App\Entity\Turn;
use Nelmio\ApiDocBundle\Annotation\Model;
use OpenApi\Annotations as OA;

class TurnResourseResponse
{
    /**
     * @OA\Property(type="string", example="success")
     */
    public $status;

    /**
     * @OA\Property(
     *     type="object",
     *     @OA\Property(
     *         property="turn",
     *         ref=@Model(type=Turn::class, groups={"turn-read"})
     *     )
     * )
     */
    public $data;
}