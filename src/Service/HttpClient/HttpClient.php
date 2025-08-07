<?php

namespace App\Service\HttpClient;

use Symfony\Component\HttpClient\CurlHttpClient;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

class HttpClient implements HttpClientInterface
{
    const DEFAULT_OPTIONS = ['verify_peer' => 0, 'verify_host' => 0];
    const DEFAULT_MAX_CONNECTIONS = 6;
    const DEFAULT_MAX_PENDING = 50;

    private $http;
    private $options;
    private $maxConnections;
    private $maxPending;

    public function __construct()
    {
        $this->http = new CurlHttpClient(
            $this->getOptions(),
            $this->getMaxConnections(),
            $this->getMaxPending()
        );
    }

    /**
     * @return mixed
     */
    protected function getOptions(): array
    {
        return $this->options ?? self::DEFAULT_OPTIONS;
    }

    /**
     * @param mixed $options
     */
    protected function setOptions($options): void
    {
        $this->options = $options;
    }

    /**
     * @return mixed
     */
    protected function getMaxConnections(): int
    {
        return $this->maxConnections ?? self::DEFAULT_MAX_CONNECTIONS;
    }

    /**
     * @param mixed $maxConnections
     */
    protected function setMaxConnections($maxConnections): void
    {
        $this->maxConnections = $maxConnections;
    }

    /**
     * @return mixed
     */
    protected function getMaxPending(): int
    {
        return $this->maxPending ?? self::DEFAULT_MAX_PENDING;
    }

    /**
     * @param mixed $maxPending
     */
    protected function setMaxPending($maxPending): void
    {
        $this->maxPending = $maxPending;
    }

    /**
     * @param $method
     * @param $url
     * @param array $options
     * @return ResponseInterface
     * @throws TransportExceptionInterface
     */
    public function request($method, $url, array $options = []): ResponseInterface
    {
        return $this->http->request($method, $url, $options);
    }
}