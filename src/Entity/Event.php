<?php

namespace App\Entity;

use App\Repository\EventRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\Translatable\Translatable;
use Symfony\Component\Validator\Constraints as Assert;
use App\ValidatorConstraints as CustomAssert;
use OpenApi\Annotations as OA;

/**
 * @ORM\Entity(repositoryClass=EventRepository::class)
 */
class Event implements Translatable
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
     * @Gedmo\Translatable
     * @ORM\Column(type="string", length=50)
     */
    private $name;

    /**
     * @var string|null
     * @Assert\Length(max="200")
     * @ORM\Column(type="string", length=200, nullable=true)
     */
    private $description;

    /**
     * @var bool
     * @Assert\NotBlank()
     * @Assert\NotNull()
     * @ORM\Column(type="boolean")
     */
    private $isStop = false;

    /**
     * @var string
     * @Gedmo\Locale
     * Used locale to override Translation listener`s locale
     * this is not a mapped field of entity metadata, just a simple property
     * @CustomAssert\RedisForeignId(
     *     key="catalogs.language.code",
     *     message="Not found resource Language on redis."
     * )
     */
    private $locale;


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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;
        return $this;

    }

    public function isStop(): ?bool
    {
        return $this->isStop;
    }

    public function setIsStop(?bool $isStop): self
    {
        $this->isStop = $isStop;
        return $this;
    }

    public function getLocale():?string
    {
        return $this->locale;
    }

    public function setLocale(?string $locale):self
    {
        $this->locale = $locale;
        return $this;
    }

}