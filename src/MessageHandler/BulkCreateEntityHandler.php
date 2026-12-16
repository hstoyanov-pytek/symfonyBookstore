<?php

namespace App\MessageHandler;

use App\Message\BulkCreateEntity;
use App\Service\DatabaseService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class BulkCreateEntityHandler
{
    public function __construct(private DatabaseService $dbService,)
    {
    }

    public function __invoke(
        BulkCreateEntity $message,
    ): mixed {
        $entities = $message->getEntities();

        $this->dbService->insertMultiple($entities);

        return $entities;
    }
}
