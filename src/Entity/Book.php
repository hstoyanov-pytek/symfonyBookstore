<?php

namespace App\Entity;

use App\Repository\BookRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BookRepository::class)]
class Book
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $datePublished = null;

    #[ORM\Column]
    private ?bool $available = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $coverPath = null;
//
//     /**
//      * @var Collection<int, Languages>
//      */
//     #[ORM\ManyToMany(targetEntity: Languages::class, inversedBy: 'books', cascade: ['persist'])]
//     #[ORM\JoinColumn(onDelete: 'CASCADE')]
//     private Collection $languages;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    private ?Author $author = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    private ?Publisher $publisher = null;

    #[ORM\ManyToOne(inversedBy: 'books')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Genre $genre = null;

    /**
     * @var Collection<int, Language>
     */
    #[ORM\ManyToMany(targetEntity: Language::class, inversedBy: 'books')]
    private Collection $language;

    public function __construct()
    {
        $this->language = new ArrayCollection();
    }
//
//     #[ORM\ManyToOne]
//     #[ORM\JoinColumn(onDelete: 'SET NULL')]
//     private ?Genres $genre = null;

    // public function __construct()
    // {
    //     $this->languages = new ArrayCollection();
    // }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getDatePublished(): ?\DateTimeImmutable
    {
        return $this->datePublished;
    }

    public function setDatePublished(\DateTimeImmutable $datePublished): static
    {
        $this->datePublished = $datePublished;

        return $this;
    }

    public function isAvailable(): ?bool
    {
        return $this->available;
    }

    public function setAvailable(bool $available): static
    {
        $this->available = $available;

        return $this;
    }

    public function getCoverPath(): ?string
    {
        return $this->coverPath;
    }

    public function setCoverPath(?string $coverPath): static
    {
        $this->coverPath = $coverPath;

        return $this;
    }
//
//     /**
//      * @return Collection<int, Languages>
//      */
//     public function getLanguages(): Collection
//     {
//         return $this->languages;
//     }
//
//     public function addLanguage(Languages $language): static
//     {
//         if (!$this->languages->contains($language)) {
//             $this->languages->add($language);
//         }
//
//         return $this;
//     }
//
//     public function removeLanguage(Languages $language): static
//     {
//         $this->languages->removeElement($language);
//
//         return $this;
//     }

    public function getAuthor(): ?Author
    {
        return $this->author;
    }

    public function setAuthor(?Author $author): static
    {
        $this->author = $author;

        return $this;
    }

    public function getPublisher(): ?Publisher
    {
        return $this->publisher;
    }

    public function setPublisher(?Publisher $publisher): static
    {
        $this->publisher = $publisher;

        return $this;
    }

//     public function getGenre(): ?Genres
//     {
//         return $this->genre;
//     }
//
//     public function setGenre(?Genres $genre): static
//     {
//         $this->genre = $genre;
//
//         return $this;
//     }

public function getGenre(): ?Genre
{
    return $this->genre;
}

public function setGenre(?Genre $genre): static
{
    $this->genre = $genre;

    return $this;
}

/**
 * @return Collection<int, Language>
 */
public function getLanguage(): Collection
{
    return $this->language;
}

public function addLanguage(Language $language): static
{
    if (!$this->language->contains($language)) {
        $this->language->add($language);
    }

    return $this;
}

public function removeLanguage(Language $language): static
{
    $this->language->removeElement($language);

    return $this;
}
}
