<?php

namespace App\Dto\API\Filters;

use App\Dto\API\QueryDto;
use Symfony\Component\Validator\Constraints as Assert;

class EntityFilterDto extends QueryDto
{
    #[Assert\All([
        new Assert\NotBlank,
        new Assert\Length(min: 1, max: 255),
        new Assert\NoSuspiciousCharacters,
    ], groups: ['get'])]
    private ?array $name = null;

    public function getName(): ?array
    {
        return $this->name;
    }

    public function setName(array $name): self
    {
        $this->name = $name;

        return $this;
    }
}
