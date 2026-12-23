<?php

namespace App\Traits;

use App\Exception\ValidationError;
use App\Exception\ValidationNullObject;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\Service\Attribute\Required;

trait ValidatorTrait
{
    private readonly ValidatorInterface $validator;
    private HttpClientInterface $client;

    #[Required]
    public function setValidator(ValidatorInterface $validator): self
    {
        $this->validator = $validator;
        return $this;
    }

    #[Required]
    public function setClient(HttpClientInterface $client): self
    {
        $this->client = $client;

        return $this;
    }
    public function validateRequest(Request $request): array
    {
        if(empty($request->getContent()))
        {
            return [];
        }

        if ('json' !== $request->getContentTypeFormat()) {
            throw new BadRequestException('Unsupported content format');
        }

        return json_decode($request->getContent(), true);
    }
    /**
     * @param object<App\Dto\EntityDto> $obj
     *
     * @throws ValidationNullObject
     * @throws ValidationError
     */
    public function validateDto(?object $obj, array $groups = []): void
    {
        if ($obj === null) {
            throw new ValidationNullObject();
        }

        $error = $this->validator->validate(value: $obj, constraints: null, groups: $groups);
        if (count($error) > 0) {
            throw new ValidationError($obj, (string)$error);
        }
    }

}
