<?php

namespace App\Schemas\QueueManager;

use OpenApi\Annotations as OA;
use Symfony\Component\Validator\Constraints as Assert;

class DelegationInput
{

    /**
     * @var string
     *
     * @Assert\NotBlank
     * @OA\Property(type="string", description="Delegation type code")
     */
    public $delegationTypeCode;

}