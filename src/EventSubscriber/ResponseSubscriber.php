<?php

namespace App\EventSubscriber;

use Experteam\ApiBaseBundle\Service\JSend\JSendInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;

class ResponseSubscriber implements EventSubscriberInterface
{
    /**
     * @var JSendInterface
     */
    private $jsend;

    public function __construct(JSendInterface $jsend)
    {
        $this->jsend = $jsend;
    }

    public static function getSubscribedEvents(): array
    {
        return [
            ResponseEvent::class => 'onKernelResponse',
            ExceptionEvent::class => 'onKernelException',
        ];
    }

    public function onKernelResponse(ResponseEvent $event)
    {
        $this->jsend->onKernelResponse($event);
    }

    public function onKernelException(ExceptionEvent $event)
    {
        $this->jsend->onKernelException($event);
    }
}