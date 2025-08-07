<?php

namespace App\Schemas\OperationEvent;

use OpenApi\Annotations as OA;
use Symfony\Component\Validator\Constraints as Assert;

class OperationEventStartInput
{

    /**
     * @var string
     *
     * @Assert\NotBlank
     * @OA\Property(type="string", description="Model type")
     */
    public $eventCode;


}