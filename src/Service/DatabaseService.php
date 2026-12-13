<?php

namespace App\Service;

use Closure;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class DatabaseService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly ValidatorInterface $validator,
    ) {
    }

    public function insert(object $obj): Response
    {
        $response = $this->validate($obj);
        $this->entityManager->persist($obj);
        $this->entityManager->flush();

        return $response;
    }

    public function update(object $obj): Response
    {
        $response = $this->validate($obj);
        $this->entityManager->flush();

        return $response;
    }

    public function validate(object $obj): string
    {
        $errors = $this->validator->validate($obj);
        if (count($errors) > 0) {
            return (string) $errors;
        }

        return 'success';
    }

    public function validateString(string $text): bool
    {
        $errors = $this->validator->validate($text, [
            new Assert\NotBlank(message: 'Invalid text field'),
            new Assert\Json(message: 'Invalid format'),
            new Assert\NoSuspiciousCharacters(restrictionLevel: Assert\NoSuspiciousCharacters::RESTRICTION_LEVEL_MINIMAL),
        ]);

        return 0 === count($errors);
    }

    public function softDelete(object $obj): Response
    {
        $response = $this->validate($obj);
        $obj->setDeleted(true);
        $this->entityManager->flush();

        return $response;
    }

    public function delete(object $obj): Response
    {
        $response = $this->validate($obj);
        $this->entityManager->remove($obj);
        $this->entityManager->flush();

        return $response;
    }
}
