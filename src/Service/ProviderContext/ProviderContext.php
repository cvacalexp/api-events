<?php

namespace App\Service\ProviderContext;

class ProviderContext implements ProviderContextInterface
{
    /**
     * @var ProviderEFlow
     */
    private $eFlow;

    public function __construct(ProviderEFlow $eFlow)
    {
        $this->eFlow = $eFlow;
    }

    public function getProvider(): ProviderInterface
    {
        /* Todo: add logic to return provider by country */
        return $this->eFlow;
    }
}