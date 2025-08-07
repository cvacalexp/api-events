<?php

namespace App\EventSubscriber;

use Doctrine\Common\EventSubscriber;
use Doctrine\ORM\Events;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Experteam\ApiRedisBundle\Service\RedisTransport\RedisTransportInterface;

class PostChangeSubscriber implements EventSubscriber
{
    /**
     * @var RedisTransportInterface
     */
    private $redisTransport;

    public function __construct(RedisTransportInterface $redisTransport)
    {
        $this->redisTransport = $redisTransport;
    }

    public function getSubscribedEvents()
    {
        return [
            Events::postPersist,
            Events::postUpdate,
            Events::postRemove
        ];
    }

    public function postPersist(LifecycleEventArgs $args)
    {
        $this->redisTransport->processEntity($args->getObject());
    }

    public function postUpdate(LifecycleEventArgs $args)
    {
        $this->redisTransport->processEntity($args->getObject());
    }

    public function postRemove(LifecycleEventArgs $args)
    {
        $this->redisTransport->processEntity($args->getObject());
    }
}