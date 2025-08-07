<?php

namespace App\MessageHandler;

use App\Entity\Action;
use App\Entity\Event;
use App\Entity\Module;
use App\Entity\ModuleHistory;
use App\Entity\Status;
use App\Entity\Turn;
use App\Message\ModuleHistoryMessage;
use App\Message\SMSMessage;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Messenger\Handler\MessageHandlerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;
use Symfony\Component\Serializer\Normalizer\AbstractObjectNormalizer;
use Symfony\Component\Serializer\SerializerInterface;
use Throwable;

class ModuleHistoryMessageHandler implements MessageHandlerInterface
{


    /**
     * @var SerializerInterface
     */
    private $serializer;

    /**
     * @var LoggerInterface
     */
    private $logger;

    /**
     * @var EntityManagerInterface
     */
    private $entityManager;

    public function __construct(SerializerInterface $serializer, LoggerInterface $logger,EntityManagerInterface $entityManager)
    {
        $this->serializer = $serializer;
        $this->logger = $logger;
        $this->entityManager = $entityManager;
    }

    /**
     * @param ModuleHistoryMessage $message
     */
    public function __invoke(ModuleHistoryMessage $message)
    {
        $key = 'ModuleHistory';
        $this->logger->info("{$key} BEGIN");

        try {
            $messageData = $message->getData();
            /** @var ModuleHistory $moduleHistory */
            $moduleHistory = $this->serializer->deserialize($messageData,ModuleHistory::class,'json',[AbstractObjectNormalizer::DISABLE_TYPE_ENFORCEMENT => true]);

            /** @var Module $module */
            $module = $this->entityManager->getRepository(Module::class)->find($moduleHistory->getModule()->getId());

            /** @var Event $event */
            $event = $this->entityManager->getRepository(Event::class)->find($moduleHistory->getEvent()->getId());

            /** @var Action $action */
            $action = $this->entityManager->getRepository(Action::class)->find($moduleHistory->getAction()->getId());

            /** @var Status $status */
            if(!is_null($moduleHistory->getStatus()))
                $status = $this->entityManager->getRepository(Status::class)->find($moduleHistory->getStatus()->getId());
            else
                $status = null;

            /** @var Turn $turn */
            if(!is_null($moduleHistory->getTurn()))
                $turn = $this->entityManager->getRepository(Turn::class)->find($moduleHistory->getTurn()->getId());
            else
                $turn = null;

            $moduleHistory->setModule($module);
            $moduleHistory->setEvent($event);
            $moduleHistory->setAction($action);
            $moduleHistory->setStatus($status);
            $moduleHistory->setTurn($turn);
            $this->entityManager->persist($moduleHistory);
            $this->entityManager->flush();

        } catch (Throwable $t) {
            $this->logger->error("{$key} ERROR: {$t->getMessage()}");
        }

        $this->logger->info("{$key} END");
    }
}