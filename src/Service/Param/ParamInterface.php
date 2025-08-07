<?php

namespace App\Service\Param;

interface ParamInterface extends \Experteam\ApiBaseBundle\Service\Param\ParamInterface
{
    /**
     * @param string $group
     * @return array
     */
    public function values(string $group = 'default'): array;
}