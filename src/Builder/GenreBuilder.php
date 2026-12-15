<?php

namespace App\Builder;

use App\Dto\GenreAPIDto;
use App\Entity\Genres;

class GenreBuilder
{
    private string $name = "";
    private bool $deleted = false;

    public function __construct(GenreAPIDto $dto = null)
    {
        if (!empty($dto)) {
            $this->name = $dto->getName();
            $this->deleted = $dto->getDeleted();
        }
    }

    public function setName(string $value): self
    {
        $this->name = $value;
        return $this;
    }

    public function setDeleted(bool $value): self
    {
        $this->deleted = $value;
        return $this;
    }

    public function build(): Genres
    {
        return new Genres()
            ->setDeleted($this->deleted)
            ->setName($this->name);
    }

    public function buildDTO(?Genres $genre): GenreAPIDto
    {
        if (empty($genre)) {
            return new GenreAPIDto()
            ->setId(-1);
        }
        return new GenreAPIDto()
            ->setDeleted($genre->isDeleted())
            ->setName($genre->getName())
            ->setId($genre->getId());
    }
}
