<?php

namespace App\Schemas\OperationEvent;


use Nelmio\ApiDocBundle\Annotation\Model;
use OpenApi\Annotations as OA;
use Symfony\Component\Validator\Constraints as Assert;

class OperationEventEndInput
{

    /**
     * @var OperationEventActionEndInput[]
     *
     * @Assert\Valid()
     * @OA\Property(
     *     type="array",
     *     @OA\Items(ref=@Model(type=OperationEventActionEndInput::class))
     * )
     */
    public $eventActions;

}