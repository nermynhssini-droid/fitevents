<?php

namespace App\Entity;

use App\Repository\EventRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EventRepository::class)]
class Event
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank(message: 'Le titre est obligatoire.')]
    #[Assert\Length(min: 3, max: 150, minMessage: 'Minimum 3 caractères.')]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'La description est obligatoire.')]
    private ?string $description = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'La date de début est obligatoire.')]
    private ?\DateTimeImmutable $startDate = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'La date de fin est obligatoire.')]
    #[Assert\GreaterThan(propertyPath: 'startDate', message: 'La fin doit être après le début.')]
    private ?\DateTimeImmutable $endDate = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'Le prix est obligatoire.')]
    #[Assert\PositiveOrZero(message: 'Le prix ne peut pas être négatif.')]
    private ?float $price = null;
#[ORM\Column]
#[Assert\NotNull(message: 'Le nombre de places libres est obligatoire.')]
#[Assert\PositiveOrZero(message: 'Les places libres ne peuvent pas être négatives.')]
#[Assert\LessThanOrEqual(propertyPath: 'capacity', message: 'Les places libres ne peuvent pas dépasser la capacité.')]
private ?int $nbPlaces = null;

#[ORM\Column(type: Types::JSON)]
private array $images = [];

#[ORM\Column]
private ?\DateTimeImmutable $createdAt = null;

#[ORM\Column(nullable: true)]
#[Assert\NotNull(message: 'La capacité est obligatoire.')]
#[Assert\Positive(message: 'La capacité doit être supérieure à 0.')]
private ?int $capacity = null;

    

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getStartDate(): ?\DateTimeImmutable
    {
        return $this->startDate;
    }

    public function setStartDate(\DateTimeImmutable $startDate): static
    {
        $this->startDate = $startDate;

        return $this;
    }

    public function getEndDate(): ?\DateTimeImmutable
    {
        return $this->endDate;
    }

    public function setEndDate(\DateTimeImmutable $endDate): static
    {
        $this->endDate = $endDate;

        return $this;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function setPrice(float $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function getNbPlaces(): ?int
    {
        return $this->nbPlaces;
    }

    public function setNbPlaces(int $nbPlaces): static
    {
        $this->nbPlaces = $nbPlaces;

        return $this;
    }

public function getImages(): array
{
    return $this->images;
}

public function setImages(array $images): static
{
    $this->images = $images;

    return $this;
}

public function addImage(string $name): static
{
    $this->images[] = $name;

    return $this;
}

public function removeImage(string $name): static
{
    $this->images = array_values(array_filter($this->images, fn ($i) => $i !== $name));

    return $this;
}

public function getMainImage(): ?string
{
    return $this->images[0] ?? null;
}

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getCapacity(): ?int
    {
        return $this->capacity;
    }

    public function setCapacity(?int $capacity): static
    {
        $this->capacity = $capacity;

        return $this;
    }
}
