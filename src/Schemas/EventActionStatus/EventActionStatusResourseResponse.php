<?php

namespace App\Schemas\EventActionStatus;

use App\Entity\EventActionStatus;
use Nelmio\ApiDocBundle\Annotation\Model;
use OpenApi\Annotations as OA;

class EventActionStatusResourseResponse
{
    /**
     * @OA\Property(type="string", example="success")
     */
    public $status;

    /**
     * @OA\Property(
     *     type="object",
     *     @OA\Property(
     *         property="eventActionStatus",
     *         ref=@Model(type=EventActionStatus::class, groups={"read"})
     *     )
     * )
     */
    public $data;
}