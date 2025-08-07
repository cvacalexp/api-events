<?php

namespace App\Entity;

use App\Repository\DelegationTypeRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Validator\Constraints as Assert;
use App\ValidatorConstraints as CustomAssert;
use OpenApi\Annotations as OA;

/**
 * @ORM\Entity(repositoryClass=DelegationTypeRepository::class)
 */
class DelegationType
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
     * @var string
     *
     * @Assert\NotBlank()
     * @Assert\Length(max="3")
     * @CustomAssert\NotOnlySymbol()
     * @ORM\Column(type="string", length=3, unique=true)
     */

    private $code;
    /**
     * @var string
     *
     * @Assert\NotBlank()
     * @Assert\Length(max="50")
     * @CustomAssert\NotOnlySymbol()
     * @ORM\Column(type="string", length=50)
     */
    private $name;


    /**
     * @return mixed
     */
    public function getId():?int
    {
        return $this->id;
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

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(?string $code): self
    {
        $this->code = $code;
        return $this;
    }


}