<?php

namespace App\Service\ProviderContext;

use App\Service\HttpXmlClient\HttpXmlClientInterface;
use App\Service\Param\ParamInterface;
use App\Util\Literal;
use DOMDocument;
use Experteam\ApiBaseBundle\Security\User;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

class ProviderEFlow implements ProviderInterface
{
    /**
     * @var HttpXmlClientInterface
     */
    private $httpXmlClient;

    /**
     * @var Environment
     */
    private $twig;

    /**
     * @var ParamInterface
     */
    private $param;

    /**
     * @var TokenStorageInterface
     */
    private $tokenStorage;

    public function __construct(HttpXmlClientInterface $httpXmlClient, Environment $twig, ParamInterface $param, TokenStorageInterface $tokenStorage)
    {
        $this->httpXmlClient = $httpXmlClient;
        $this->twig = $twig;
        $this->param = $param;
        $this->tokenStorage = $tokenStorage;
    }

    /**
     * @param string $username
     * @param string $password
     * @return array [status, message, token, stationCode]
     */
    public function login(string $username, string $password): array
    {
        /** @var User $user */
        $user = $this->tokenStorage->getToken()->getUser();
        $session = $user->getSession();
        if (is_null($session))
            throw new BadRequestHttpException(Literal::ERROR_SESSION);

        /* TODO: retrieve system from session installation id to generate netid */

        try {
            $xmlContent = $this->twig->render('eflow/login.xml.twig', [
                'username' => $username,
                'password' => $password,
                'netid' => ''
            ]);
        } catch (LoaderError | RuntimeError | SyntaxError $e) {
            return [false, 'Error render template', null, null];
        }

        $xml = new DOMDocument();
        $xml->loadXML($xmlContent);

        $token = null;
        $stationCode = null;

        try {
            $xmlRes = $this->httpXmlClient->makeRequest(
                $this->param->values()['QUEUE_MANAGER_PROVIDER_URL'],
                $xml,
                'queue-manager-login'
            );

            if ($xmlRes === false)
                return [false, 'Incorrect response from EFlow Login Service', null, null];

            $DOMDoc = new DOMDocument();
            $DOMDoc->loadXML($xmlRes->asXML());

            /* TODO: add login to process eflow login response */

            [$status, $message] = $this->enableStation($stationCode, $token);
            if (!$status)
                return [false, $message, $token, $stationCode];

        } catch (ClientExceptionInterface | RedirectionExceptionInterface | ServerExceptionInterface | TransportExceptionInterface $e) {
            return [false, 'Error connection to EFlow Login Service', null, null];
        }

        return [true, 'Ok', $token, $stationCode];
    }

    /**
     * @param string $token
     * @param string $stationCode
     * @param string $stopCode
     * @return array [status, message]
     */
    public function logout(string $token, string $stationCode, string $stopCode): array
    {
        $status = true;
        $message = 'Ok';

        /* TODO: add login to call eflow logout service */

        return [$status, $message];
    }

    /**
     * @param string $token
     * @param string $stationCode
     * @return array [status, message, turnId, turnNumber, lineId, lineName, waitTime]
     */
    public function start(string $token, string $stationCode): array
    {
        $turnId = null;
        $turnNumber = null;
        $lineId = null;
        $lineName = null;
        $waitTime = null;

        /* TODO: add login to call eflow start service */

        return [true, 'Ok', $turnId, $turnNumber, $lineId, $lineName, $waitTime];
    }

    /**
     * @param string $token
     * @param string $stationCode
     * @param string $turnId
     * @param string $lineId
     * @return array [status, message]
     */
    public function finish(string $token, string $stationCode, string $turnId, string $lineId): array
    {
        [$status, $message] = $this->endLine($token, $stationCode, $turnId, $lineId, true);
        if (!$status)
            return [false, $message];

        [$status, $message] = $this->endTurn($token, $stationCode, $turnId, true);
        if (!$status)
            return [false, $message];

        return [true, 'Ok'];
    }

    /**
     * @param string $token
     * @param string $stationCode
     * @param string $turnId
     * @param string $lineId
     * @return array [status, message]
     */
    public function cancel(string $token, string $stationCode, string $turnId, string $lineId): array
    {
        [$status, $message] = $this->endLine($token, $stationCode, $turnId, $lineId, false);
        if (!$status)
            return [false, $message];

        [$status, $message] = $this->endTurn($token, $stationCode, $turnId, false);
        if (!$status)
            return [false, $message];

        return [true, 'Ok'];
    }

    /**
     * @param string $token
     * @param string $stationCode
     * @param string $turnId
     * @return array [status, message]
     */
    public function reannounce(string $token, string $stationCode, string $turnId): array
    {

        /* TODO: add login to call eflow reannounce service */

        return [true, 'Ok'];
    }

    /**
     * @param string $token
     * @param string $stationCode
     * @param string $turnId
     * @return array
     */
    public function recall(string $token, string $stationCode, string $turnId): array
    {
        $turnId = null;
        $turnNumber = null;
        $lineId = null;
        $lineName = null;
        $waitTime = null;

        /* TODO: add login to call eflow start service */

        return [true, 'Ok', $turnId, $turnNumber, $lineId, $lineName, $waitTime];
    }

    /**
     * @param string $token
     * @param string $stationCode
     * @return array [status, message]
     */
    protected function enableStation(string $token, string $stationCode): array
    {

        /* TODO: add login to call eflow enable station service */

        return [true, 'Ok'];
    }

    /**
     * @param string $token
     * @param string $stationCode
     * @param string $stopCode
     * @return array [status, message]
     */
    protected function disableStation(string $token, string $stationCode, string $stopCode): array
    {

        /* TODO: add login to call eflow disable station service */

        return [true, 'Ok'];
    }

    /**
     * @param string $token
     * @param string $stationCode
     * @param string $turnId
     * @param bool $success
     * @return array [status, message]
     */
    protected function endTurn(string $token, string $stationCode, string $turnId, bool $success): array
    {

        /* TODO: add login to call eflow end turn service */

        return [true, 'Ok'];
    }

    /**
     * @param string $token
     * @param string $stationCode
     * @param string $turnId
     * @param string $lineId
     * @param bool $success
     * @return array [status, message]
     */
    protected function endLine(string $token, string $stationCode, string $turnId, string $lineId, bool $success): array
    {

        /* TODO: add login to call eflow end line service */

        return [true, 'Ok'];
    }
}