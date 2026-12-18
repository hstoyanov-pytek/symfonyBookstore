<?php

namespace App\Message;

use Symfony\Component\Messenger\Attribute\AsMessage;

#[AsMessage('async')]
class DeleteEntity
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
