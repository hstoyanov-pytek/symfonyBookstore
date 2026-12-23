<?php

namespace App\Dto\API;

use App\Domain\AuthorId;
use App\Entity\Author;
use Symfony\Bridge\Doctrine\Validator\Constraints\EntityExists;
use Symfony\Component\Validator\Constraints as Assert;

class AuthorDto
{
    #[Assert\NotBlank(groups: ['delete'])]
    #[EntityExists(entityClass: Author::class, repositoryMethod: 'existsById', groups: ['update', 'delete', 'create'])]
    private AuthorId $id;

    #[Assert\NotBlank(groups:['create', 'update'])]
    #[Assert\Length(min: 1, max: 255, groups: ['create', 'update'])]
    #[Assert\NoSuspiciousCharacters(groups: ['create', 'update'])]
    private string $name;

    #[Assert\IsFalse(groups: ['delete'])]
    #[Assert\IsNull(groups: ['create', 'update'], message: 'Use delete instead!')]
    private bool $deleted;
    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $value): self
    {
        $this->name = $value;

        return $this;
    }
    public function getDeleted(): bool
    {
        return $this->deleted ?? false;
    }

    public function setDeleted(bool $value): self
    {
        $this->deleted = $value;

        return $this;
    }
    public function getId(): AuthorId
    {
        return $this->id;
    }

    public function setId(AuthorId $value): self
    {
        $this->id = $value;

        return $this;
    }
}
