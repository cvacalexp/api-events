<?php

namespace App\Service\HttpXmlClient;

use DOMDocument;
use SimpleXMLElement;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;

interface HttpXmlClientInterface
{
    /**
     * @param $url
     * @param DOMDocument $document
     * @param string $logPrefix
     * @param array|string|null $authBasic
     * @param array $options
     * @return SimpleXMLElement|false
     * @throws ClientExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws ServerExceptionInterface
     * @throws TransportExceptionInterface
     */
    public function makeRequest($url, DOMDocument $document, string $logPrefix = '', $authBasic = null, array $options = []);
}