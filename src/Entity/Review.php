<?php

namespace App\Entity;

use App\Repository\ReviewRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ReviewRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Review
{
    /**
     * Technikai mezők: Modern PHP 8.4 Asymmetric Visibility.
     * Bárki olvashatja ($review->id), de csak a Doctrine/Entity írhatja.
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public private(set) ?int $id = null;

    #[ORM\Column(name: 'created_at')]
    public private(set) ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(name: 'updated_at')]
    public private(set) ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(name: 'company_name', length: 255)]
    #[Assert\NotBlank(message: 'A cégnév megadása kötelező!')]
    private ?string $companyName = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: 'Kérlek, adj meg egy értékelést!')]
    #[Assert\Range(notInRangeMessage: 'Az értékelés 1 és 5 között lehet!', min: 1, max: 5)]
    private ?int $rating = null;

    #[ORM\Column(name: 'review_text', type: Types::TEXT)]
    #[Assert\NotBlank(message: 'A vélemény szövege nem lehet üres!')]
    private ?string $reviewText = null;

    #[ORM\Column(name: 'author_email', length: 255)]
    #[Assert\NotBlank(message: 'Az e-mail cím kötelező!')]
    #[Assert\Email(message: 'Kérlek, valós e-mail címet adj meg!')]
    private ?string $authorEmail = null;

    public function getGravatarHash(): string
    {
        return md5(strtolower(trim($this->authorEmail)));
    }

    public function getCompanyName(): ?string
    {
        return $this->companyName;
    }

    public function setCompanyName(string $companyName): self
    {
        $this->companyName = $companyName;

        return $this;
    }

    public function getRating(): ?int
    {
        return $this->rating;
    }

    public function setRating(int $rating): self
    {
        $this->rating = $rating;

        return $this;
    }

    public function getReviewText(): ?string
    {
        return $this->reviewText;
    }

    public function setReviewText(string $reviewText): self
    {
        $this->reviewText = $reviewText;

        return $this;
    }

    public function getAuthorEmail(): ?string
    {
        return $this->authorEmail;
    }

    public function setAuthorEmail(string $authorEmail): self
    {
        $this->authorEmail = $authorEmail;

        return $this;
    }

    public function getGravatarUrl(int $size = 80, string $default = 'identicon'): string
    {
        return sprintf(
            'https://www.gravatar.com/avatar/%s?s=%d&d=%s',
            $this->getGravatarHash(),
            $size,
            $default
        );
    }

    #[ORM\PrePersist]
    public function setInitialTimestamps(): void
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    #[ORM\PreUpdate]
    public function updateTimestamp(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }
}
