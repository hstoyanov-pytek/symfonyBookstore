<?php

namespace App\Builder;

use App\Dto\API\AuthorDto;
use App\Entity\Author;

class AuthorBuilder
{
    private string $name = "";
    private bool $deleted = false;  // TODO remove

    public function __construct(AuthorDto $dto = null)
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

    public function build(): Author  // TODO require the DTO as a parameter
    {
        return new Author()
            ->setDeleted($this->deleted)
            ->setName($this->name);
    }

    public function buildDTO(?Author $author): AuthorDto
    {
        if (empty($author)) {
            return new AuthorDto()
            ->setId(-1);
        }
        return new AuthorDto()
            ->setDeleted($author->isDeleted())
            ->setName($author->getName())
            ->setId($author->getId());
    }
}
