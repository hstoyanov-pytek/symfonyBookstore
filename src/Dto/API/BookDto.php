<?php

namespace App\Dto\API;

use App\Enum\BookStatus;
use DateTimeImmutable;
use Symfony\Component\Serializer\Attribute\SerializedName;
use Symfony\Component\Validator\Constraints as Assert;

class BookDto
{
    #[Assert\NotBlank(groups: ['delete'])]
    private string $id;

    #[Assert\NotBlank(groups:['create', 'update'])]
    #[Assert\Length(min: 1, max: 255, groups: ['create', 'update'])]
    #[Assert\NoSuspiciousCharacters(groups: ['create', 'update'])]
    private string $title;

    #[Assert\Length(min: 1, max: 255, groups: ['create', 'update'])]
    #[Assert\NoSuspiciousCharacters(groups: ['create', 'update'])]
    #[Assert\NotBlank]
    #[Assert\Choice(callback: [BookStatus::class, 'getValues'])]
    private string $status = "";

    #[Assert\DateTime]
    private DateTimeImmutable $datePublished;

    #[Assert\NoSuspiciousCharacters(groups: ['create', 'update'])]
    private string $coverPath = "";

    #[Assert\NoSuspiciousCharacters(groups: ['create', 'update'])]
    #[Assert\NotBlank(groups:['create', 'update'])]
    private string $author;

    #[Assert\NoSuspiciousCharacters(groups: ['create', 'update'])]
    #[Assert\NotBlank(groups:['create', 'update'])]
    private string $genre;

    #[Assert\All([
        new Assert\NoSuspiciousCharacters(groups: ['create', 'update']),
        new Assert\NotBlank(groups:['create', 'update']),
    ])]
    private array $language;

    #[Assert\NoSuspiciousCharacters(groups: ['create', 'update'])]
    #[Assert\NotBlank(groups:['create', 'update'])]
    private string $publisher;


    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $value): self
    {
        $this->id = $value;

        return $this;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function getDatePublished(): DateTimeImmutable
    {
        return $this->datePublished;
    }

    public function setDatePublished(DateTimeImmutable $datePublished): self
    {
        $this->datePublished = $datePublished;

        return $this;
    }

    public function getCoverPath(): string
    {
        return $this->coverPath;
    }

    public function setCoverPath(string $coverPath): self
    {
        $this->coverPath = $coverPath;

        return $this;
    }
    public function getAuthor(): string
    {
        return $this->author;
    }

    public function setAuthor(string $author): self
    {
        $this->author = $author;

        return $this;
    }

    public function getGenre(): string
    {
        return $this->genre;
    }

    public function setGenre(string $genre): self
    {
        $this->genre = $genre;

        return $this;
    }

    public function getLanguage(): array
    {
        return $this->language;
    }

    public function setLanguage(array $language): self
    {
        $this->language = $language;

        return $this;
    }

    public function getPublisher(): string
    {
        return $this->publisher;
    }

    public function setPublisher(string $publisher): self
    {
        $this->publisher = $publisher;

        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(BookStatus $status): self
    {
        $this->status = $status->value;

        return $this;
    }


}
