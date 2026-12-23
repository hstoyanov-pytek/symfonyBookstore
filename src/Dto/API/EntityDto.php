<?php

namespace App\Dto\API;

use Symfony\Component\Validator\Constraints as Assert;

class EntityDto
{
    #[Assert\NotBlank(groups: ['delete'])]
    private string $id;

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
    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $value): self
    {
        $this->id = $value;

        return $this;
    }
}
