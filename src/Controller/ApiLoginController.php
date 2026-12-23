<?php

namespace App\Controller;

use App\Entity\User;
use App\Traits\SerializerTrait;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class ApiLoginController extends AbstractController
{
    use SerializerTrait;

    #[Route('/testAuth', name: 'api_login', methods:['POST'])]
    public function index(
        HttpClientInterface $client,
        Request $request,
    ): JsonResponse
    {
        $response = $client->request(
            'POST',
            'http://127.0.0.1:8002/auth/token',
            ['headers'=> [
                'authToken' => $request->headers->get('authToken'),
            ]]
        );



        return JsonResponse::fromJsonString($response->getContent());
    }
}
