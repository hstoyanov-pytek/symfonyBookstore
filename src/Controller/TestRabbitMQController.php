<?php

namespace App\Controller;

use App\Service\RabbitMQReceive;
use App\Service\RabbitMQSend;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TestRabbitMQController extends AbstractController
{
    #[Route('/testRabbit', name: 'app_test_rabbit_m_q')]
    public function index(RabbitMQSend $rabbitSend): Response
    {
        $msg = $rabbitSend->sendMessage();
        return $this->render('test_rabbit_mq/index.html.twig', [
            // 'msg' => $msg,
        ]);
    }

    #[Route('/testReceive', name: 'app_receive')]
    public function receiver(RabbitMQReceive $rabbitReceive): Response
    {
        $rabbitReceive->receive();
        return $this->render('test_rabbit_mq/index.html.twig', [
            // 'msg' => $msg,
        ]);
    }
}
