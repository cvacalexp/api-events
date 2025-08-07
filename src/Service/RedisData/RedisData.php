<?php

namespace App\Service\RedisData;

use Experteam\ApiRedisBundle\Service\RedisClient\RedisClientInterface;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class RedisData implements RedisDataInterface
{
    /**
     * @var RedisClientInterface
     */
    protected $redisClient;

    /**
     * @param RedisClientInterface $redisClient
     */
    public function __construct(RedisClientInterface $redisClient)
    {
        $this->redisClient = $redisClient;
    }

    /**
     * @param int $id
     * @param bool $throw
     * @return mixed
     */
    public function getLocation(int $id, bool $throw = true)
    {
        $location = $this->redisClient->hget('companies.location', $id);
        if ($throw && is_null($location))
            throw new BadRequestHttpException("Error retrieving Location data on redis.");

        return $location;
    }

    /**
     * @param int $id
     * @param bool $throw
     * @return mixed
     */
    public function getInstallation(int $id, bool $throw = true)
    {
        $installation = $this->redisClient->hget('companies.installation', $id);
        if ($throw && is_null($installation))
            throw new BadRequestHttpException("Error retrieving Installation data on redis.");

        return $installation;
    }

    /**
     * @param int $installationId
     * @param bool $throw
     * @return mixed
     */
    public function getLocationByInstallation(int $installationId, bool $throw = true)
    {
        $installation = $this->getInstallation($installationId, $throw);

        return $this->getLocation($installation->location_id ?? 0, $throw);
    }

    /**
     * @param int $id
     * @param bool $throw
     * @return mixed
     */
    public function getCompanyCountry(int $id, bool $throw = true)
    {
        $companyCountry = $this->redisClient->hget('companies.companyCountry', $id);
        if ($throw && is_null($companyCountry))
            throw new BadRequestHttpException("Error retrieving CompanyCountry data on redis.");

        return $companyCountry;
    }

    /**
     * @param int $locationId
     * @param bool $throw
     * @return mixed
     */
    public function getCompanyCountryByLocation(int $locationId, bool $throw = true)
    {
        $location = $this->getLocation($locationId, $throw);

        return $this->getCompanyCountry($location->company_country_id ?? 0, $throw);
    }

    /**
     * @param int $id
     * @param bool $throw
     * @return mixed
     */
    public function getUser(int $id, bool $throw = true)
    {
        $user = $this->redisClient->hget('security.user', $id);
        if ($throw && is_null($user))
            throw new BadRequestHttpException("Error retrieving User data on redis.");

        return $user;
    }

    /**
     * @param int $id
     * @param bool $throw
     * @return mixed
     */
    public function getSystem(int $id, bool $throw = true)
    {
        $system = $this->redisClient->hget('companies.system', $id);
        if ($throw && is_null($system))
            throw new BadRequestHttpException("Error retrieving System data on redis.");

        return $system;
    }
}