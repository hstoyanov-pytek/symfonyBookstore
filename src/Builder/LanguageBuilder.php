<?php

namespace App\Builder;

use App\Dto\API\LanguageDto;
use App\Entity\Languages;

class LanguageBuilder
{
    private string $name = "";
    private bool $deleted = false;

    public function __construct(LanguageDto $dto = null)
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

    public function build(): Languages
    {
        return new Languages()
            ->setDeleted($this->deleted)
            ->setName($this->name);
    }

    public function buildDTO(?Languages $language): LanguageDto
    {
        if (empty($language)) {
            return new LanguageDto()
            ->setId(-1);
        }
        return new LanguageDto()
            ->setDeleted($language->isDeleted())
            ->setName($language->getName())
            ->setId($language->getId());
    }
}
