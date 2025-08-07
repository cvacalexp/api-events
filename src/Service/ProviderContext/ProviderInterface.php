<?php

namespace App\Service\ProviderContext;

interface ProviderInterface
{
    /**
     * @param string $username
     * @param string $password
     * @return array [status, message, token, stationCode]
     */
    public function login(string $username, string $password): array;

    /**
     * @param string $token
     * @param string $stationCode
     * @param string $stopCode
     * @return array [status, message]
     */
    public function logout(string $token, string $stationCode, string $stopCode): array;

    /**
     * @param string $token
     * @param string $stationCode
     * @return array [status, message, turnId, turnNumber, lineId, lineName, waitTime]
     */
    public function start(string $token, string $stationCode): array;

    /**
     * @param string $token
     * @param string $stationCode
     * @param string $turnId
     * @param string $lineId
     * @return array [status, message]
     */
    public function finish(string $token, string $stationCode, string $turnId, string $lineId): array;

    /**
     * @param string $token
     * @param string $stationCode
     * @param string $turnId
     * @param string $lineId
     * @return array [status, message]
     */
    public function cancel(string $token, string $stationCode, string $turnId, string $lineId): array;

    /**
     * @param string $token
     * @param string $stationCode
     * @param string $turnId
     * @return array [status, message]
     */
    public function reannounce(string $token, string $stationCode, string $turnId): array;

    /**
     * @param string $token
     * @param string $stationCode
     * @param string $turnId
     * @return array
     */
    public function recall(string $token, string $stationCode, string $turnId): array;
}