<?php

namespace App\Entity;

use App\Repository\TurnRepository;
use Doctrine\ORM\Mapping as ORM;
use Experteam\ApiBaseBundle\Traits\LocalCreatedAtEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Validator\Constraints as Assert;
use App\ValidatorConstraints as CustomAssert;
use OpenApi\Annotations as OA;
use Fresh\DoctrineEnumBundle\Validator\Constraints as DoctrineAssert;

/**
 * @ORM\Entity(repositoryClass=TurnRepository::class)
 */
class Turn
{
    use TimestampableEntity,LocalCreatedAtEntity;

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
     * @var string
     *
     * @Assert\NotBlank()
     * @Assert\Length(max="10")
     * @ORM\Column(type="string", length=10)
     */
    private $identifier;

    /**
     * @var string
     *
     * @Assert\NotBlank()
     * @Assert\Length(max="5")
     * @CustomAssert\NotOnlySymbol()
     * @ORM\Column(type="string", length=5, unique=true)
     */
    private $number;

    /**
     * @ORM\Column(type="TurnStatusType", nullable=true)
     * @DoctrineAssert\Enum(entity="App\DBAL\Types\TurnStatusType")
     */
    private $status;

    /**
     * @var string
     *
     * @Assert\NotBlank()
     * @Assert\Length(max="10")
     * @ORM\Column(type="string", length=10)
     */
    private $lineIdentifier;

    /**
     * @var string
     *
     * @Assert\NotBlank()
     * @Assert\Length(max="150")
     * @ORM\Column(type="string", length=150)
     */
    private $lineName;

    /**
     * @var string
     *
     * @Assert\NotBlank()
     * @Assert\Length(max="10")
     * @ORM\Column(type="string", length=10, nullable=true)
     */
    private $sectionIdentifier;

    /**
     *
     * @ORM\ManyToOne(targetEntity=Delegation::class)
     * @ORM\JoinColumn(nullable=true)
     */
    private $delegation;

    /**
     * @Assert\NotBlank()
     * @ORM\Column(type="bigint")
     */
    private $waitTime = 0;

    /**
     * @Assert\NotBlank()
     * @ORM\Column(type="bigint",nullable=true)
     */
    private $attentionTime = 0;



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

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getNumber(): ?string
    {
        return $this->number;
    }

    public function setNumber(?string $number): self
    {
        $this->number = $number;
        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function getIdentifier(): ?string
    {
        return $this->identifier;
    }

    public function setIdentifier(?string $identifier): self
    {
        $this->identifier = $identifier;
        return $this;
    }

    public function getLineIdentifier(): ?string
    {
        return $this->lineIdentifier;
    }

    public function setLineIdentifier(?string $lineIdentifier): self
    {
        $this->lineIdentifier = $lineIdentifier;
        return $this;
    }

    public function getLineName(): ?string
    {
        return $this->lineName;
    }

    public function setLineName(?string $lineName): self
    {
        $this->lineName = $lineName;
        return $this;
    }

    public function getSectionIdentifier(): ?string
    {
        return $this->sectionIdentifier;
    }

    public function setSectionIdentifier(?string $sectionIdentifier): self
    {
        $this->sectionIdentifier = $sectionIdentifier;
        return $this;
    }

    public function getDelegation(): ?Delegation
    {
        return $this->delegation;
    }

    public function setDelegation(?Delegation $delegation): self
    {
        $this->delegation = $delegation;
        return $this;
    }

    public function getWaitTime(): ?int
    {
        return $this->waitTime;
    }

    public function setWaitTime(?int $waitTime): self
    {
        $this->waitTime = $waitTime;
        return $this;
    }

    public function getAttentionTime(): ?int
    {
        return $this->attentionTime;
    }

    public function setAttentionTime(?int $attentionTime): self
    {
        $this->attentionTime = $attentionTime;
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