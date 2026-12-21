<?php

namespace App\Message\API;

class DeletePublisherMessage
{
    public function __construct(
        private object $dto,
    ) {
    }
    public function getDto(): object
    {
        return $this->dto;
    }
}
