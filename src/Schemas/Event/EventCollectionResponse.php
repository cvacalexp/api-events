<?php

namespace App\Schemas\Event;

use App\Entity\Event;
use Nelmio\ApiDocBundle\Annotation\Model;
use OpenApi\Annotations as OA;

class EventCollectionResponse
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
     *         property="events",
     *         type="array",
     *         @OA\Items(ref=@Model(type=Event::class, groups={"read"}))
     *     )
     * )
     */
    public $data;
}