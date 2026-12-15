<?php

namespace App\Builder;

use App\Dto\AuthorAPIDto;
use App\Entity\Author;
use App\Exception\EntityNotFound;

class AuthorBuilder
{
    private string $name = "";
    private bool $deleted = false;

    public function __construct(AuthorAPIDto $dto = null)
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

    public function build(): Author
    {
        return new Author()
            ->setDeleted($this->deleted)
            ->setName($this->name);
    }

    public function buildDTO(?Author $author): AuthorAPIDto
    {
        if (empty($author)) {
            return new AuthorAPIDto()
            ->setId(-1);
        }
        return new AuthorAPIDto()
            ->setDeleted($author->isDeleted())
            ->setName($author->getName())
            ->setId($author->getId());
    }
}
