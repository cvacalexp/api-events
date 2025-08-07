<?php

namespace App\Schemas\QueueManager;

use OpenApi\Annotations as OA;
use Symfony\Component\Validator\Constraints as Assert;

class LoginInput
{

    /**
     * @var string
     *
     * @Assert\NotBlank
     * @OA\Property(type="string", description="username")
     */
    public $username;

    /**
     * @var string
     *
     * @Assert\NotBlank
     * @OA\Property(type="string", description="password")
     */
    public $password;



}