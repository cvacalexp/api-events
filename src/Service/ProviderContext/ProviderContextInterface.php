<?php

namespace App\Service\ProviderContext;

interface ProviderContextInterface
{
    public function getProvider(): ProviderInterface;
}