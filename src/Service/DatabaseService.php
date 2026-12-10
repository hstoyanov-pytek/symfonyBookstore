<?php

namespace App\Service;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Exception\ValidationFailedException;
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
        if ($this->validate($obj)) {
            $this->entityManager->persist($obj);
            $this->entityManager->flush();
        } else {
            return new Response('Invalid object', Response::HTTP_BAD_REQUEST);
        }

        return new Response('Success', Response::HTTP_CREATED);
    }

    public function update(object $obj): Response
    {
        if ($this->validate($obj)) {
            $this->entityManager->flush();
        } else {
            return new Response('Invalid object', Response::HTTP_BAD_REQUEST);
        }

        return new Response('Success', Response::HTTP_OK);
    }

    private function validate(object $obj): bool
    {
        $errors = $this->validator->validate($obj);

        if (count($errors) > 0) {
            throw new ValidationFailedException($obj, $errors);
        }

        return true;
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
        if ($this->validate($obj)) {
            $obj->setDeleted(true);
            $this->entityManager->flush();
        } else {
            return new Response('Invalid object', Response::HTTP_BAD_REQUEST);
        }

        return new Response('Success', Response::HTTP_OK);
    }

    public function delete(object $obj): Response
    {
        if ($this->validate($obj)) {
            $this->entityManager->remove($obj);
            $this->entityManager->flush();
        } else {
            return new Response('Invalid object', Response::HTTP_BAD_REQUEST);
        }

        return new Response('Success', Response::HTTP_OK);
    }
}
