<?php

namespace App\Entity;

use App\Repository\ModuleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Validator\Constraints as Assert;
use DateTime;
use OpenApi\Annotations as OA;

/**
 * @ORM\Entity(repositoryClass=ModuleRepository::class)
 */
class Module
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
     *
     * @ORM\Column(type="bigint")
     */
    private $companyCountryId;

    /**
     * @Assert\NotBlank()
     * @ORM\Column(type="bigint")
     */
    private $locationId;

    /**
     * @Assert\NotBlank()
     * @ORM\Column(type="bigint")
     */
    private $installationId;

    /**
     * @Assert\NotBlank()
     * @ORM\Column(type="bigint")
     */
    private $systemId;

    /**
     * @Assert\NotBlank()
     * @ORM\Column(type="bigint")
     */
    private $lastUserId;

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
     * @ORM\Column(type="datetime",nullable=true)
     */
    private $startAvailable;

    /**
     * @var bool
     * @Assert\NotBlank()
     * @Assert\NotNull()
     * @ORM\Column(type="boolean")
     */
    private $availableForTurn = false;

    /**
     * @var string|null
     *
     * @Assert\Length(max="200")
     * @ORM\Column(type="string", length=200, nullable=true)
     */
    private $token;

    /**
     * @var string|null
     *
     * @Assert\Length(max="10")
     * @ORM\Column(type="string", length=10, nullable=true)
     */
    private $stationCode;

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
     * @var ArrayCollection|Collection
     *
     * @Assert\Valid
     * @ORM\OneToMany(targetEntity=ModuleHistory::class, mappedBy="module")
     */
    private $moduleHistory;


    public function __construct()
    {
        $this->moduleHistory = new ArrayCollection();
    }

    /**
     * @return mixed
     */
    public function getId():?int
    {
        return $this->id;
    }

    public function setId(?int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getCompanyCountryId(): ?int
    {
        return $this->companyCountryId;
    }

    public function setCompanyCountryId(?int $companyCountryId): self
    {
        $this->companyCountryId = $companyCountryId;
        return $this;
    }

    public function getLocationId(): ?int
    {
        return $this->locationId;
    }

    public function setLocationId(?int $locationId): self
    {
        $this->locationId = $locationId;
        return $this;
    }

    public function getInstallationId(): ?int
    {
        return $this->installationId;
    }

    public function setInstallationId(?int $installationId): self
    {
        $this->installationId = $installationId;
        return $this;
    }

    public function getSystemId(): ?int
    {
        return $this->systemId;
    }

    public function setSystemId(?int $systemId): self
    {
        $this->systemId = $systemId;
        return $this;
    }

    public function getLastUserId(): ?int
    {
        return $this->lastUserId;
    }

    public function setLastUserId(?int $lastUserId): self
    {
        $this->lastUserId = $lastUserId;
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

    public function getStartAvailable(): ?DateTime
    {
        return $this->startAvailable;
    }

    public function setStartAvailable(?DateTime $startAvailable): self
    {
        $this->startAvailable = $startAvailable;
        return $this;
    }

    public function isAvailableForTurn(): ?bool
    {
        return $this->availableForTurn;
    }

    public function setAvailableForTurn(?bool $availableForTurn): self
    {
        $this->availableForTurn = $availableForTurn;
        return $this;
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function setToken(?string $token): self
    {
        $this->token = $token;
        return $this;
    }

    public function getStationCode(): ?string
    {
        return $this->stationCode;
    }

    public function setStationCode(?string $stationCode): self
    {
        $this->stationCode = $stationCode;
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

    public function getModuleHistory(): Collection
    {
        return $this->moduleHistory;
    }

    public function addModuleHistory(ModuleHistory $moduleHistory): self
    {
        $moduleHistory->setModule($this);
        $this->moduleHistory->add($moduleHistory);

        return $this;
    }

}