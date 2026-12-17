<?php

namespace App\Message;

use Symfony\Component\Messenger\Attribute\AsMessage;

#[AsMessage('async')]
class CreateEntity
{
    public function __construct(
        // private object $entity,
        private object $dto,
    ) {
    }
    // /**
    //  * @return Entity
    //  */
    // public function getEntity(): object
    // {
    //     return $this->entity;
    // }

    public function getDto(): object
    {
        return $this->dto;
    }
}
