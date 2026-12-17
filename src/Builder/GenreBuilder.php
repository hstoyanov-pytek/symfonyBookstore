<?php

namespace App\Builder;

use App\Dto\API\GenreDto;
use App\Entity\Genres;

class GenreBuilder
{
    private string $name = "";
    private bool $deleted = false;

    public function __construct(GenreDto $dto = null)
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

    public function buildDTO(?Genres $genre): GenreDto
    {
        if (empty($genre)) {
            return new GenreDto()
            ->setId(-1);
        }
        return new GenreDto()
            ->setDeleted($genre->isDeleted())
            ->setName($genre->getName())
            ->setId($genre->getId());
    }
}
