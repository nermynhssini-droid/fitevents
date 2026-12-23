<?php

namespace App\Entity;

use App\Repository\PromotionRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PromotionRepository::class)]
#[UniqueEntity(fields: ['code'], message: 'Ce code existe déjà.')]
class Promotion
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 40, unique: true)]
    #[Assert\NotBlank(message: 'Le code est obligatoire.')]
    #[Assert\Regex(pattern: '/^[A-Z0-9_-]+$/', message: 'Majuscules, chiffres, - et _ uniquement.')]
    private ?string $code = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'La réduction est obligatoire.')]
    #[Assert\Range(min: 1, max: 100, notInRangeMessage: 'La réduction doit être entre 1 et 100 %.')]
    private ?int $discountPercent = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'La date de début est obligatoire.')]
    private ?\DateTimeImmutable $startDate = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'La date de fin est obligatoire.')]
    #[Assert\GreaterThan(propertyPath: 'startDate', message: 'La fin doit être après le début.')]
    private ?\DateTimeImmutable $endDate = null;

    #[ORM\Column(nullable: true)]
    #[Assert\Positive(message: 'Doit être supérieur à 0.')]
    private ?int $maxUses = null;

    #[ORM\Column(options: ['default' => 0])]
    private int $usedCount = 0;

    #[ORM\Column(options: ['default' => true])]
    private bool $isActive = true;

    public function getId(): ?int { return $this->id; }

    public function getCode(): ?string { return $this->code; }
    public function setCode(string $code): static { $this->code = strtoupper(trim($code)); return $this; }

    public function getDiscountPercent(): ?int { return $this->discountPercent; }
    public function setDiscountPercent(?int $discountPercent): static { $this->discountPercent = $discountPercent; return $this; }

    public function getStartDate(): ?\DateTimeImmutable { return $this->startDate; }
    public function setStartDate(?\DateTimeImmutable $startDate): static { $this->startDate = $startDate; return $this; }

    public function getEndDate(): ?\DateTimeImmutable { return $this->endDate; }
    public function setEndDate(?\DateTimeImmutable $endDate): static { $this->endDate = $endDate; return $this; }

    public function getMaxUses(): ?int { return $this->maxUses; }
    public function setMaxUses(?int $maxUses): static { $this->maxUses = $maxUses; return $this; }

    public function getUsedCount(): int { return $this->usedCount; }
    public function setUsedCount(int $usedCount): static { $this->usedCount = $usedCount; return $this; }
    public function incrementUsedCount(): static { ++$this->usedCount; return $this; }

    public function isActive(): bool { return $this->isActive; }
    public function setIsActive(bool $isActive): static { $this->isActive = $isActive; return $this; }

    /** Retourne un message d'erreur si le code n'est pas utilisable, sinon null. */
    public function getInvalidReason(?\DateTimeImmutable $now = null): ?string
    {
        $now ??= new \DateTimeImmutable();

        if (!$this->isActive) {
            return 'Ce code promo est désactivé.';
        }
        if ($now < $this->startDate) {
            return 'Ce code promo n\'est pas encore valable.';
        }
        if ($now > $this->endDate) {
            return 'Ce code promo a expiré.';
        }
        if (null !== $this->maxUses && $this->usedCount >= $this->maxUses) {
            return 'Ce code promo a atteint son nombre maximum d\'utilisations.';
        }

        return null;
    }
}
