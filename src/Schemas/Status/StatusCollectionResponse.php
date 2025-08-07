<?php

namespace App\Schemas\Status;

use App\Entity\Status;
use Nelmio\ApiDocBundle\Annotation\Model;
use OpenApi\Annotations as OA;

class StatusCollectionResponse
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
     *         property="statuses",
     *         type="array",
     *         @OA\Items(ref=@Model(type=Status::class, groups={"read"}))
     *     )
     * )
     */
    public $data;
}