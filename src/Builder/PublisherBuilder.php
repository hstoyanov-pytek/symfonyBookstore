<?php

namespace App\Builder;

use App\Dto\API\PublisherDto;
use App\Entity\Publisher;

class PublisherBuilder
{
    private string $name = "";
    private bool $deleted = false;

    public function __construct(?PublisherDto $dto)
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

    public function build(): Publisher
    {
        return new Publisher()
            ->setDeleted($this->deleted)
            ->setName($this->name);
    }

    public function buildDTO(?Publisher $publisher): PublisherDto
    {
        if (empty($publisher)) {
            return new PublisherDto()
            ->setId(-1);
        }
        return new PublisherDto()
            ->setDeleted($publisher->isDeleted())
            ->setName($publisher->getName())
            ->setId($publisher->getId());
    }
}
