<?php

namespace App\Dto;

class BookDetailsDTO
{
    public function __construct(
        public string $title,
        public string $author,
        public string $publisher,
        public string $genre,
        public array $languages,
        public string $coverPath,
        public \DateTimeImmutable $publishedDate,
        public bool $available,
    ) {
    }
}
