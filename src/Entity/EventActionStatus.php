<?php

namespace App\Entity;

use App\Repository\EventActionStatusRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use OpenApi\Annotations as OA;

/**
 * @ORM\Entity(repositoryClass=EventActionStatusRepository::class)
 * @ORM\Table(uniqueConstraints={@ORM\UniqueConstraint(columns={"event_id", "action_id"})})
 * @UniqueEntity(fields={"event", "action"}, errorPath="event", message="This eventId and actionId are already in use.")
 */
class EventActionStatus
{
    use TimestampableEntity;

    /**
     * @ORM\Id()
     * @ORM\GeneratedValue()
     * @ORM\Column(type="bigint")
     * @OA\Property(type="number", description="Id")
     */
    private $id;

    /**
     * @Assert\NotBlank()
     * @ORM\ManyToOne(targetEntity=Event::class)
     * @ORM\JoinColumn(nullable=false)
     */
    private $event;

    /**
     * @OA\Property(type="number")
     */
    public $eventId = 0;

    /**
     * @Assert\NotBlank()
     * @ORM\ManyToOne(targetEntity=Action::class)
     * @ORM\JoinColumn(nullable=false)
     */
    private $action;

    /**
     * @OA\Property(type="number")
     */
    public $actionId = 0;

    /**
     *
     * @ORM\ManyToOne(targetEntity=Status::class)
     * @ORM\JoinColumn(nullable=true)
     */
    private $status;

    /**
     * @OA\Property(type="number")
     */
    public $statusId = 0;

    /**
     *
     * @ORM\ManyToOne(targetEntity=Status::class)
     * @ORM\JoinColumn(nullable=true)
     */
    private $statusQm;

    /**
     * @OA\Property(type="number")
     */
    public $statusQmId = 0;



    /**
     * @return mixed
     */
    public function getId():?int
    {
        return $this->id;
    }

    public function getEvent(): ?Event
    {
        return $this->event;
    }

    public function setEvent(?Event $event): self
    {
        $this->event = $event;
        return $this;
    }

    public function getAction(): ?Action
    {
        return $this->action;
    }

    public function setAction(?Action $action): self
    {
        $this->action = $action;
        return $this;
    }

    public function getStatus(): ?Status
    {
        return $this->status;
    }

    public function setStatus(?Status $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function getStatusQm():?Status
    {
        return $this->statusQm;
    }

    public function setStatusQm(?Status $statusQm): self
    {
        $this->statusQm = $statusQm;
        return $this;
    }


}