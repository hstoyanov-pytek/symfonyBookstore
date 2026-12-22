<?php

namespace App\Dto\API\Filters;

use Symfony\Component\Validator\Constraints as Assert;

class PublisherFilterDto
{
    #[Assert\NotBlank(groups: ['get'])]
    #[Assert\Length(min: 1, max: 255, groups: ['get'])]
    #[Assert\NoSuspiciousCharacters(groups: ['get'])]
    private string $name;

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }
}
