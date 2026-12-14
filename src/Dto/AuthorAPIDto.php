<?php

namespace App\Dto;
use Symfony\Component\Validator\Constraints as Assert;
class AuthorAPIDto
{
    #[Assert\NotBlank(groups:['create', 'update'])]
    #[Assert\Length(min: 1, max: 255, groups: ['create', 'update'])]
    #[Assert\NoSuspiciousCharacters(groups: ['create', 'update'])]
    private string $name;

    #[Assert\IsFalse(groups: ['delete'])]
    #[Assert\NotNull(groups: ['delete'])]
    private bool $deleted;

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $value): void
    {
        $this->name = $value;
    }
    public function getDeleted(): bool
    {
        return $this->deleted;
    }

    public function setDeleted(bool $value): void
    {
        $this->deleted = $value;
    }
}
