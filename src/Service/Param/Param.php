<?php

namespace App\Service\Param;

use Exception;

class Param extends \Experteam\ApiBaseBundle\Service\Param\Param implements ParamInterface
{
    /**
     * @var array
     */
    protected $values = [];

    /**
     * @var string[]
     */
    protected $names = [
        'default' => [
            'QUEUE_MANAGER_PROVIDER_URL'
        ]
    ];

    /**
     * @param string $group
     * @return array
     * @throws Exception
     */
    public function values(string $group = 'default'): array
    {
        if (empty($this->values[$group])) {
            $_names = $this->names[$group];

            $this->values[$group] = count($_names) > 1 ?
                $this->findByName($_names) :
                [$_names[0] => $this->findOneByName($_names[0])];
        }

        return $this->values[$group];
    }
}