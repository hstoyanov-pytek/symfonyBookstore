<?php

namespace App\Dto;
use Symfony\Bridge\Doctrine\Validator\Constraints\EntityExists;
use Symfony\Component\Validator\Constraints as Assert;
use App\Entity\Author;
class AuthorAPIDto
{
    #[Assert\PositiveOrZero]
    #[EntityExists(entityClass: Author::class)]
    public int $id;

    #[Assert\NotBlank]
    #[Assert\Length(min: 1, max: 255)]
    #[Assert\NoSuspiciousCharacters]
    public string $name;
}
