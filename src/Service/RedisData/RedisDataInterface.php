<?php

namespace App\Service\RedisData;

interface RedisDataInterface
{

    /**
     * @param int $id
     * @param bool $throw
     * @return mixed
     */
    public function getLocation(int $id, bool $throw = true);

    /**
     * @param int $id
     * @param bool $throw
     * @return mixed
     */
    public function getInstallation(int $id, bool $throw = true);

    /**
     * @param int $installationId
     * @param bool $throw
     * @return mixed
     */
    public function getLocationByInstallation(int $installationId, bool $throw = true);

    /**
     * @param int $id
     * @param bool $throw
     * @return mixed
     */
    public function getCompanyCountry(int $id, bool $throw = true);

    /**
     * @param int $locationId
     * @param bool $throw
     * @return mixed
     */
    public function getCompanyCountryByLocation(int $locationId, bool $throw = true);

    /**
     * @param int $id
     * @param bool $throw
     * @return mixed
     */
    public function getUser(int $id, bool $throw = true);

    /**
     * @param int $id
     * @param bool $throw
     * @return mixed
     */
    public function getSystem(int $id, bool $throw = true);
}