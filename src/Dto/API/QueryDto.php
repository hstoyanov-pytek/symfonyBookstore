<?php

namespace App\Dto\API;

use Symfony\Component\Validator\Constraints as Assert;

class QueryDto
{
    #[Assert\Positive]
    private int $page = 1;

    #[Assert\Positive]
    private int $limit = 20;

    #[Assert\Type(type: 'boolean')]
    private bool $available = true;

    public function getPage(): int
    {
        return $this->page;
    }

    public function setPage(int $page): self
    {
        $this->page = $page;

        return $this;
    }

    public function getLimit(): int
    {
        return $this->limit;
    }

    public function setLimit(int $limit): self
    {
        $this->limit = $limit;

        return $this;
    }

    public function isAvailable(): bool
    {
        return $this->available;
    }

    public function setAvailable(bool $available): self
    {
        $this->available = $available;

        return $this;
    }
}
