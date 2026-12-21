<?php

namespace App\Entity;

use App\Doctrine\Type\LanguageIdType;
use App\Domain\LanguageId;
use App\Repository\LanguageRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\IdGenerator\UuidGenerator;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: LanguageRepository::class)]
class Language
{
    #[ORM\Id]
    #[ORM\Column(type: LanguageIdType::class, unique: true)]
    // [ORM\GeneratedValue(strategy: 'CUSTOM')]
    // [ORM\CustomIdGenerator(class: UuidGenerator::class)]
    private LanguageId $id;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column]
    private ?bool $deleted = null;

    /**
     * @var Collection<int, Book>
     */
    #[ORM\ManyToMany(targetEntity: Book::class, mappedBy: 'language')]
    private Collection $books;

    private string $placeholder = 'None';

    public function __construct()
    {
        $this->books = new ArrayCollection();
        $this->id = new LanguageId();
    }

    public function getId(): LanguageId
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

    public function addBook(Book $book): static
    {
        if (!$this->books->contains($book)) {
            $this->books->add($book);
            $book->addLanguage($this);
        }

        return $this;
    }

    public function removeBook(Book $book): static
    {
        if ($this->books->removeElement($book)) {
            $book->removeLanguage($this);
        }

        return $this;
    }
}
