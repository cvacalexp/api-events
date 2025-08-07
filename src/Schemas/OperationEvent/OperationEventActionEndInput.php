<?php

namespace App\Schemas\OperationEvent;

use OpenApi\Annotations as OA;
use Symfony\Component\Validator\Constraints as Assert;
use DateTime;

class OperationEventActionEndInput
{

    /**
     * @var string
     *
     * @Assert\NotBlank
     * @OA\Property(type="string", description="Action code")
     */
    public $code;

    /**
     * @var string
     *
     * @Assert\NotBlank()
     * @Assert\DateTime(format="Y-m-d H:i:s")
     */
    public $eventBegin;

    /**
     * @var string
     *
     * @Assert\NotBlank()
     * @Assert\DateTime(format="Y-m-d H:i:s")
     */
    public $eventFinish;

    /**
     * @OA\Property(type="boolean")
     * @Assert\NotBlank()
     */
    public $success;

}