<?php

namespace App\Schemas\QueueManager;

use OpenApi\Annotations as OA;

class StartOutput
{

    /**
     * @OA\Property(type="string")
     */
    public $taskNum;

    /**
     * @OA\Property(type="string")
     */
    public $taskId;

    /**
     * @OA\Property(type="string")
     */
    public $lineId;

    /**
     * @OA\Property(type="string")
     */
    public $lineDes;

    /**
     * @OA\Property(type="string")
     */
    public $waitTime;

    /**
     * @OA\Property(type="string")
     */
    public $attentionTime;
}