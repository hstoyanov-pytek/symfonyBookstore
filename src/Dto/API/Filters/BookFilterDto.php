<?php

namespace App\Dto\API\Filters;

use App\Dto\API\QueryDto;
use Symfony\Component\Validator\Constraints as Assert;

class BookFilterDto extends QueryDto
{
    #[Assert\All([
        new Assert\NotBlank,
        new Assert\Length(min: 1, max: 255),
        new Assert\NoSuspiciousCharacters,
    ], groups: ['get'])]
    private ?array $authors = null;

    #[Assert\All([
        new Assert\NotBlank,
        new Assert\Length(min: 1, max: 255),
        new Assert\NoSuspiciousCharacters,
    ], groups: ['get'])]
    private ?array $languages = null;

    #[Assert\All([
        new Assert\NotBlank,
        new Assert\Length(min: 1, max: 255),
        new Assert\NoSuspiciousCharacters,
    ], groups: ['get'])]
    private ?array $genres = null;

    #[Assert\All([
        new Assert\NotBlank,
        new Assert\Length(min: 1, max: 255),
        new Assert\NoSuspiciousCharacters,
    ], groups: ['get'])]
    private ?array $publishers = null;

    public function getPublishers(): ?array
    {
        return $this->publishers;
    }

    public function setPublishers(?array $publishers): self
    {
        $this->publishers = $publishers;

        return $this;
    }

    public function getGenres(): ?array
    {
        return $this->genres;
    }

    public function setGenres(?array $genres): self
    {
        $this->genres = $genres;

        return $this;
    }

    public function getLanguages(): ?array
    {
        return $this->languages;
    }

    public function setLanguages(?array $languages): self
    {
        $this->languages = $languages;

        return $this;
    }

    public function getAuthors(): ?array
    {
        return $this->authors;
    }

    public function setAuthors(?array $authors): self
    {
        $this->authors = $authors;

        return $this;
    }

    public function areFiltersEmpty(): bool
    {
        return empty($this->getAuthors()) &&
                empty($this->getGenres()) &&
                empty($this->getGenres()) &&
                empty($this->getPublishers());
    }
}
