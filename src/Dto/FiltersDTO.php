<?php

namespace App\Dto;

class FiltersDTO
{
    private array $authors;
    private array $genres;
    private array $languages;
    private array $publishers;

    public function fromArray(array $array): FiltersDTO
    {
        $this->authors = array_key_exists('authors', $array) ? $array['authors'] : [];
        $this->genres = array_key_exists('genres', $array) ? $array['genres'] : [];
        $this->languages = array_key_exists('languages', $array) ? $array['languages'] : [];
        $this->publishers = array_key_exists('publishers', $array) ? $array['publishers'] : [];

        return $this;
    }

    public function getAuthors(): array
    {
        return $this->authors;
    }

    public function setAuthors(array $value): void
    {
        $this->authors = $value;
    }
    public function getGenres(): array
    {
        return $this->genres;
    }

    public function setGenres(array $value): void
    {
        $this->genres = $value;
    }
    public function getPublishers(): array
    {
        return $this->publishers;
    }

    public function setPublishers(array $value): void
    {
        $this->publishers = $value;
    }
    public function getLanguages(): array
    {
        return $this->languages;
    }

    public function setLanguages(array $value): void
    {
        $this->languages = $value;
    }
}
