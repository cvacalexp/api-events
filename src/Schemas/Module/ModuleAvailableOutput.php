<?php

namespace App\Schemas\Module;

use OpenApi\Annotations as OA;

class ModuleAvailableOutput
{

    /**
     * @OA\Property(type="string")
     */
    public $facitityCode;

    /**
     * @var string[]
     *
     * @OA\Property(type="array", @OA\Items(type="integer"), description="array [Installation Id].")
     */
    public $counter = [];

    /**
     * @var string[]
     *
     * @OA\Property(type="array", @OA\Items(type="integer"), description="array [Installation Id].")
     */
    public $dropoff = [];

    /**
     * @var string[]
     *
     * @OA\Property(type="array", @OA\Items(type="integer"), description="array [Installation Id].")
     */
    public $prework = [];

}