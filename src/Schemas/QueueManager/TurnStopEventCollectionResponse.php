<?php

namespace App\Schemas\QueueManager;

use App\Entity\Action;
use Nelmio\ApiDocBundle\Annotation\Model;
use OpenApi\Annotations as OA;

class TurnStopEventCollectionResponse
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
     *         property="eventActions",
     *         type="array",
     *         @OA\Items(ref=@Model(type=Action::class, groups={"turn-read-stop-event"}))
     *     )
     * )
     */
    public $data;
}