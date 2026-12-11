<?php

namespace App\Dto;
use Symfony\Component\Validator\Constraints as Assert;
class AuthorAPIDto
{
    #[Assert\Valid]
    public int $id;

    #[Assert\NotBlank]
    #[Assert\Length(min: 1, max: 255)]
    #[Assert\NoSuspiciousCharacters]
    public string $name;
}
