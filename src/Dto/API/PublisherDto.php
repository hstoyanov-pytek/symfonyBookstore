<?php

namespace App\Dto\API;

use App\Entity\Publisher;
use Symfony\Bridge\Doctrine\Validator\Constraints\EntityExists;
use Symfony\Component\Validator\Constraints as Assert;

class PublisherDto
{
    #[Assert\NotBlank(groups: ['delete'])]
    #[EntityExists(entityClass: Publisher::class, repositoryMethod: 'existsById', groups: ['update', 'delete', 'create'])]
    private int $id;

    #[Assert\NotBlank(groups:['create', 'update'])]
    #[Assert\Length(min: 1, max: 255, groups: ['create', 'update'])]
    #[Assert\NoSuspiciousCharacters(groups: ['create', 'update'])]
    private string $name;

    #[Assert\IsFalse(groups: ['delete'])]
    #[Assert\IsNull(groups: ['create', 'update'], message: 'Use delete instead!')]
    private bool $deleted;

    private string $entityClass = "Publisher";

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
    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $value): self
    {
        $this->id = $value;

        return $this;
    }

    public function getEntityClass(): string
    {
        return $this->entityClass;
    }

    public function setEntityClass(string $entityClass): self
    {
        $this->entityClass = $entityClass;

        return $this;
    }
}
