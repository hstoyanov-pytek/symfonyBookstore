<?php

namespace App\Traits;

use App\Exception\ValidationError;
use App\Exception\ValidationNullObject;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Contracts\Service\Attribute\Required;

trait ValidatorTrait
{
    private readonly ValidatorInterface $validator;

    #[Required]
    public function setValidator(ValidatorInterface $validator): self
    {
        $this->validator = $validator;
        return $this;
    }

    public function validateRequest(Request $request): array
    {
        if ('json' !== $request->getContentTypeFormat()) {
            throw new BadRequestException('Unsupported content format');
        }
        return json_decode($request->getContent(), true);
    }
    /**
     * @param EntityDto $obj
     *
     * @throws ValidationNullObject
     * @throws ValidationError
     *
     * @return Entity validatedEntity
     */
    public function validateDto(?object $obj, array $groups = []): object
    {
        if ($obj === null) {
            throw new ValidationNullObject();
        }

        $error = $this->validator->validate(value: $obj, constraints: null, groups: $groups);
        if (count($error) > 0) {
            throw new ValidationError($obj, (string)$error);
        }

        $entityBuilderClass =  "\\App\\Builder\\". $obj->getEntityClass() . "Builder";
        $entityBuilder = new ($entityBuilderClass)($obj);
        $entity = $entityBuilder->build();

        // return the valid entity to be inserted
        return $entity;
    }
}
