<?php

namespace App\Entity;

use App\Doctrine\Type\GenreIdType;
use App\Domain\GenreId;
use App\Repository\GenreRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\IdGenerator\UuidGenerator;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: GenreRepository::class)]
class Genre
{
    #[ORM\Id]
    #[ORM\Column(type: GenreIdType::class, unique: true)]
    // [ORM\GeneratedValue(strategy: 'CUSTOM')]
    // [ORM\CustomIdGenerator(class: UuidGenerator::class)]
    private GenreId $id;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column]
    private ?bool $deleted = null;

    private string $placeholder = 'None';

    public function __construct()
    {
        $this->id = new GenreId();
    }

    public function getId(): GenreId
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name ?? $this->placeholder;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function isDeleted(): ?bool
    {
        return $this->deleted;
    }

    public function setDeleted(bool $deleted): static
    {
        $this->deleted = $deleted;

        return $this;
    }
}
