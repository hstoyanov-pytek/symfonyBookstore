<?php

namespace App\MessageHandler;

use App\Message\BulkUpdateEntity;
use App\Service\DatabaseService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class BulkUpdateEntityHandler
{
    public function __construct(private DatabaseService $dbService,)
    {
    }

    public function __invoke(
        BulkUpdateEntity $message,
    ): mixed {
        $entities = $message->getEntities();

        $this->dbService->insertMultiple($entities);

        return $entities;
    }
}
