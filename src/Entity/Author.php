<?php

namespace App\Entity;

use App\Doctrine\Type\AuthorIdType;
use App\Domain\AuthorId;
use App\Repository\AuthorRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\IdGenerator\UuidGenerator;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: AuthorRepository::class)]
class Author
{
    #[ORM\Id]
    #[ORM\Column(type: AuthorIdType::class, unique: true)]
    // [ORM\GeneratedValue(strategy: 'CUSTOM')]
    // [ORM\CustomIdGenerator(class: UuidGenerator::class)]
    private AuthorId $id;


    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column]
    private bool $deleted = false;

    private string $placeholder = 'None';

    public function __construct()
    {
        $this->id = new AuthorId();
    }

    public function getId(): AuthorId
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->deleted ? $this->placeholder : $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function isDeleted(): bool
    {
        return $this->deleted;
    }

    public function setDeleted(bool $deleted): static
    {
        $this->deleted = $deleted;

        return $this;
    }
}
