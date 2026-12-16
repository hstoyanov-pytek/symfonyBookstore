<?php

namespace App\Message;

use Symfony\Component\Messenger\Attribute\AsMessage;

#[AsMessage('async')]
class BulkUpdateEntity
{
    /**
     * @param Entity[] $entities
     */
    public function __construct(
        private array $entities,
    ) {
    }

    /**
     * @return Entity[]
     */
    public function getEntities(): array
    {
        return $this->entities;
    }
}
