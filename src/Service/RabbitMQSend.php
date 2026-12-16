<?php

namespace App\Service;

use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use PhpAmqpLib\Wire\AMQPTable;

class RabbitMQSend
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

    public function sendMessage(): string
    {
        $msg = new AMQPMessage("Hello world");
        $this->channel->basic_publish($msg, '', 'hello');

        $this->channel->close();
        $this->connection->close();

        return "Maybe we sent it?";
    }
}
