<?php

namespace App\Dto;

class FiltersDTO
{
    public array $authors;
    public array $genres;
    public array $languages;
    public array $publishers;

    public function fromArray(array $array): FiltersDTO
    {
        $this->authors = array_key_exists('authors', $array) ? $array['authors'] : [];
        $this->genres = array_key_exists('genres', $array) ? $array['genres'] : [];
        $this->languages = array_key_exists('languages', $array) ? $array['languages'] : [];
        $this->publishers = array_key_exists('publishers', $array) ? $array['publishers'] : [];

        return $this;
    }
}
