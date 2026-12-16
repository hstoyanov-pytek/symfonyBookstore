<?php

namespace App\Service;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class DatabaseService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly ValidatorInterface $validator,
    ) {
    }

    public function insert(object $obj): void
    {
        $this->entityManager->persist($obj);
        $this->flush();
    }
    /**
     * @param array[] $objects
     */
    public function insertMultiple(array $objects): void
    {
        foreach ($objects as $obj) {
            $this->entityManager->persist($obj);
        }

        $this->flush();
    }

    /**
     * @param ConstraintViolationListInterface[] $errors
     * @param string[] $groups
     */
    public function validate(?object $obj, array &$errors, array $groups = []): void
    {
        if ($obj === null) {
            $errors[] = [
                'error' => 'Object passed to validate is null'
            ];
            return;
        }

        $error = $this->validator->validate(value: $obj, constraints: null, groups: $groups);
        if (count($error) > 0) {
            $errors[] = (string) $error;
        }
    }

    public function softDelete(object $obj): void
    {
        $obj->setDeleted(true);
    }

    public function flush(): void
    {
        $this->entityManager->flush();
    }

    public function delete(object $obj): void
    {
        $this->entityManager->remove($obj);
        $this->flush();
    }

    public function validateRequest(Request $request): array
    {
        if ('json' !== $request->getContentTypeFormat()) {
            throw new BadRequestException('Unsupported content format');
        }
        return json_decode($request->getContent(), true);
    }
}
