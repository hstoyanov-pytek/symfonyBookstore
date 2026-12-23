<?php

namespace App\Traits;

use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Contracts\Service\Attribute\Required;

trait SerializerTrait
{
    private SerializerInterface $serializerInterface;
    private NormalizerInterface $normalizerInterface;
    private DenormalizerInterface $denormalizerInterface;

    public function deserialize(mixed $data, string $type, string $format = 'json', array $context = []): mixed
    {
        return $this->serializerInterface->deserialize($data, $type, $format, $context);
    }

    public function serialize(mixed $data, string $format, array $context = []): string
    {
        return $this->serializerInterface->serialize($data, $format, $context);
    }

    public function normalize(mixed $data, ?string $format = null, array $context = []) : array|string|int|float|bool|\ArrayObject|null
    {
        return $this->normalizerInterface->normalize($data, $format, $context);
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        return $this->denormalizerInterface->denormalize($data, $type, $format, $context);
    }

    #[Required]
    public function setSerializerInterface(SerializerInterface $serializerInterface): self
    {
        $this->serializerInterface = $serializerInterface;

        return $this;
    }

    #[Required]
    public function setNormalizerInterface(NormalizerInterface $normalizerInterface): self
    {
        $this->normalizerInterface = $normalizerInterface;

        return $this;
    }

    #[Required]
    public function setDenormalizerInterface(DenormalizerInterface $denormalizerInterface): self
    {
        $this->denormalizerInterface = $denormalizerInterface;

        return $this;
    }
}
