<?php

namespace App\Entity;

use App\Repository\ModuleHistoryRepository;
use Doctrine\ORM\Mapping as ORM;
use Experteam\ApiBaseBundle\Traits\LocalCreatedAtEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Validator\Constraints as Assert;
use DateTime;
use OpenApi\Annotations as OA;

/**
 * @ORM\Entity(repositoryClass=ModuleHistoryRepository::class)
 */
class ModuleHistory
{
    use TimestampableEntity, LocalCreatedAtEntity;

    /**
     * @ORM\Id()
     * @ORM\GeneratedValue()
     * @ORM\Column(type="bigint")
     * @OA\Property(type="number", description="Id")
     */
    private $id;

    /**
     *
     * @ORM\ManyToOne(targetEntity=Module::class)
     * @ORM\JoinColumn(nullable=false)
     */
    private $module;


    /**
     * @Assert\NotBlank()
     * @ORM\Column(type="bigint")
     */
    private $userId;

    /**
     *
     * @ORM\ManyToOne(targetEntity=Turn::class)
     * @ORM\JoinColumn(nullable=true)
     */
    private $turn;


    /**
     * @Assert\NotBlank()
     * @ORM\ManyToOne(targetEntity=Event::class)
     * @ORM\JoinColumn(nullable=false)
     */
    private $event;


    /**
     * @Assert\NotBlank()
     * @ORM\ManyToOne(targetEntity=Action::class)
     * @ORM\JoinColumn(nullable=false)
     */
    private $action;


    /**
     *
     * @ORM\ManyToOne(targetEntity=Status::class)
     * @ORM\JoinColumn(nullable=true)
     */
    private $status;


    /**
     * @var DateTime
     *
     * @Assert\NotBlank()
     * @ORM\Column(type="datetime")
     */
    private $actionBegin;

    /**
     * @var DateTime
     *
     * @Assert\NotBlank()
     * @ORM\Column(type="datetime")
     */
    private $actionFinish;

    /**
     * @var bool
     * @Assert\NotBlank()
     * @Assert\NotNull()
     * @ORM\Column(type="boolean")
     */
    private $actionSuccess = false;

    /**
     * @var string|null
     *
     * @Assert\Length(max="200")
     * @ORM\Column(type="string", length=200, nullable=true)
     */
    private $errorMessage;


    /**
     * @var array
     *
     * @OA\Property(
     *     type="object",
     *     @OA\Property(
     *          property="string",
     *          type="string"
     *     )
     * )
     * @ORM\Column(type="json", nullable=true)
     */
    private $extraFields;


    /**
     * @return mixed
     */
    public function getId():?int
    {
        return $this->id;
    }

    public function getModule(): ?Module
    {
        return $this->module;
    }

    public function setModule(?Module $module): self
    {
        $this->module = $module;
        return $this;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function setUserId(?int $userId): self
    {
        $this->userId = $userId;
        return $this;
    }

    public function getTurn(): ?Turn
    {
        return $this->turn;
    }

    public function setTurn(?Turn $turn): self
    {
        $this->turn = $turn;
        return $this;
    }

    public function getActionBegin(): ?DateTime
    {
        return $this->actionBegin;
    }

    public function setActionBegin(?DateTime $actionBegin): self
    {
        $this->actionBegin = $actionBegin;
        return $this;
    }

    public function getActionFinish(): ?DateTime
    {
        return $this->actionFinish;
    }

    public function setActionFinish(?DateTime $actionFinish): self
    {
        $this->actionFinish = $actionFinish;
        return $this;
    }

    public function isActionSuccess(): ?bool
    {
        return $this->actionSuccess;
    }

    public function setActionSuccess(?bool $actionSuccess): self
    {
        $this->actionSuccess = $actionSuccess;
        return $this;
    }


    public function getErrorMessage(): ?string
    {
        return $this->errorMessage;
    }

    public function setErrorMessage(?string $errorMessage): self
    {
        $this->errorMessage = $errorMessage;
        return $this;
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

    public function getExtraFields(): ?array
    {
        return $this->extraFields;
    }

    public function setExtraFields(?array $extraFields): self
    {
        $this->extraFields = $extraFields;

        return $this;
    }

}