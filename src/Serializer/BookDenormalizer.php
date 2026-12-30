<?php

namespace App\Serializer;

use App\Dto\API\BookDto;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;


class BookDenormalizer implements DenormalizerInterface
{
    public function __construct(
        #[Autowire(service: 'serializer.denormalizer.array')]
        private readonly DenormalizerInterface $denormalizer,

    ){}

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        return $data[0];
    }

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $data instanceof BookDto;
    }

    public function getSupportedTypes(?string $format): array
    {
        return [
            BookDto::class => true
        ];
    }
}
