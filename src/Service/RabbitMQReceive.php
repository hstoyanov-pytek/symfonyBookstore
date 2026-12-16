<?php

namespace App\Service;

use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use PhpAmqpLib\Wire\AMQPTable;
use Throwable;

class RabbitMQReceive
{
    private $connection = null;
    private $channel = null;
    public function __construct()
    {
        $this->connection = new AMQPStreamConnection('127.0.0.1', 32774, 'guest', 'guest');
        $this->channel = $this->connection->channel();

        $this->channel->queue_declare(
            'hello',
            false,
            true,
            false,
            false,
            false,
            new AMQPTable(['x-queue-type' => 'quorum'])
        );
    }

    public function receive(): void
    {
        $callback = function (AMQPMessage $msg) {
            echo '[x] RECEIVED ', $msg->getBody(), "\n";
        };

        $this->channel->basic_consume('hello', '', false, true, false, false, $callback);

        try {
            $this->channel->consume();
        } catch (Throwable $e) {
            echo $e->getMessage();
        }

        $this->channel->close();
        $this->connection->close();
    }
}
