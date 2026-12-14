<?php

namespace App\Service;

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
        $this->entityManager->persist($obj);
        $this->entityManager->flush();

        return new Response(status: Response::HTTP_CREATED);
    }

    public function update(object $obj): Response
    {
        $this->entityManager->flush();

        return new Response(status: Response::HTTP_ACCEPTED);
    }
    /**
     * @param ConstraintViolationListInterface[] $errors
     * @param string[] $groups
     */
    public function validate(object $obj, array& $errors, array $groups = []): void
    {
        $error = $this->validator->validate($obj, null, $groups);
        if (count($error) > 0) {
            $errors[] = $error;
        }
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
        $obj->setDeleted(true);
        $this->entityManager->flush();

        return new Response(status: Response::HTTP_OK);
    }

    public function delete(object $obj): Response
    {
        $response = $this->validate($obj);
        $this->entityManager->remove($obj);
        $this->entityManager->flush();

        return $response;
    }
}
