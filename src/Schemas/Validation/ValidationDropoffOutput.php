<?php

namespace App\Schemas\Validation;

use OpenApi\Annotations as OA;

class ValidationDropoffOutput
{

    /**
     * @OA\Property(type="string",)
     */
    public $moduleType;

    /**
     * @OA\Property(type="string")
     */
    public $position;


}