<?php

namespace App\Service\HttpXmlClient;

use App\Service\HttpClient\HttpClientInterface;
use Experteam\ApiBaseBundle\Service\ELKLogger\ELKLoggerInterface;
use DOMDocument;
use SimpleXMLElement;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;

class HttpXmlClient implements HttpXmlClientInterface
{
    /**
     * @var HttpClientInterface
     */
    protected $httpClient;

    /**
     * @var ParameterBagInterface
     */
    protected $parameterBag;

    /**
     * @var ELKLoggerInterface
     */
    protected $logger;

    public function __construct(HttpClientInterface $httpClient, ParameterBagInterface $parameterBag, ELKLoggerInterface $elkLogger)
    {
        $this->parameterBag = $parameterBag;
        $this->logger = $elkLogger;
        $this->httpClient = $httpClient;
    }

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
    public function makeRequest($url, DOMDocument $document, string $logPrefix = '', $authBasic = null, array $options = [])
    {
        $document->formatOutput = true;
        $body = $document->saveXML();
        $registerLogs = ($_ENV['APP_SECURITY_ACCESS_ROLE'] !== 'IS_ANONYMOUS');

        $defaultOptions = [
            'verify_peer' => false,
            'verify_host' => false,
            'ciphers' => 'DEFAULT@SECLEVEL=1',
            'timeout' => $this->parameterBag->get('app.http.client.timeout')
        ];

        $options = array_merge($defaultOptions, $options, ['body' => $body]);

        if (!is_null($authBasic)) {
            $options['auth_basic'] = $authBasic;
        }

        if ($registerLogs) {
            $this->logger->infoLog("{$logPrefix}request", ['xml' => $body]);
        }

        $res = $this->httpClient->request('POST', $url, $options)->getContent(false);

        if ($registerLogs) {
            $this->logger->infoLog("{$logPrefix}response", ['xml' => $res]);
        }

        return simplexml_load_string(utf8_encode($res));
    }
}