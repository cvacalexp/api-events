<?php

namespace App\Entity;

use App\Repository\DelegationRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Validator\Constraints as Assert;
use OpenApi\Annotations as OA;

/**
 * @ORM\Entity(repositoryClass=DelegationRepository::class)
 */
class Delegation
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
     * @ORM\ManyToOne(targetEntity=DelegationType::class)
     * @ORM\JoinColumn(nullable=false)
     */
    private $delegationType;

    /**
     * @var integer
     * @Assert\NotBlank()
     * @ORM\Column(type="bigint")
     */
    private $locationId;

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
     * @Assert\Length(max="10")
     * @ORM\Column(type="string", length=10)
     */
    private $sectionIdentifier;


    /**
     * @return mixed
     */
    public function getId():?int
    {
        return $this->id;
    }


    public function getLocationId():?int
    {
        return $this->locationId;
    }

    public function setLocationId(?int $locationId): self
    {
        $this->locationId = $locationId;
        return $this;
    }

    public function getDelegationType(): ?DelegationType
    {
        return $this->delegationType;
    }

    public function setDelegationType(?DelegationType $delegationType): self
    {
        $this->delegationType = $delegationType;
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

    public function getSectionIdentifier(): ?string
    {
        return $this->sectionIdentifier;
    }

    public function setSectionIdentifier(?string $sectionIdentifier): self
    {
        $this->sectionIdentifier = $sectionIdentifier;
        return $this;
    }




}