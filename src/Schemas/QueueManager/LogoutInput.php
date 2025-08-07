<?php

namespace App\Schemas\QueueManager;

use OpenApi\Annotations as OA;
use Symfony\Component\Validator\Constraints as Assert;

class LogoutInput
{

    /**
     * @var string
     *
     * @Assert\NotBlank
     * @OA\Property(type="string", description="Event code")
     */
    public $eventCode;

    /**
     * @var string
     *
     * @Assert\NotBlank
     * @OA\Property(type="string", description="Action code")
     */
    public $actionCode;



}