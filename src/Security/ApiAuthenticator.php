<?php

namespace App\Security;

use App\Traits\SerializerTrait;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAuthenticationException;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\PreAuthenticatedUserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\Authenticator\Passport\SelfValidatingPassport;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * @see https://symfony.com/doc/current/security/custom_authenticator.html
 */
class ApiAuthenticator extends AbstractAuthenticator
{
    use SerializerTrait;

    public function __construct(
        private HttpClientInterface $client
    ){}

    /**
     * Called on every request to decide if this authenticator should be
     * used for the request. Returning `false` will cause this authenticator
     * to be skipped.
     */
    public function supports(Request $request): ?bool
    {
        // dd("supports called");
        dd($request->headers->has('x-authToken'));
        return $request->headers->has('x-authToken');
    }

    public function authenticate(Request $request): Passport
    {
        dump("attempting to authenticate");
        // dd($request);
        $apiToken = $request->headers->get('x-authToken');
        if (null === $apiToken) {
        // The token header was empty, authentication fails with HTTP Status
        // Code 401 "Unauthorized"
            throw new CustomUserMessageAuthenticationException('No API token provided.');
        }
        dump($apiToken);
        $response = $this->client->request(
            'POST',
            'http://127.0.0.1:8002/auth/token',
            ['headers'=> [
                'x-authToken' => $apiToken,
            ]]
        );

        dump($response);
        if($response->getStatusCode() === 200)
        {
            // throw new UnauthorizedHttpException("Unauthorized");
            $user = $this->deserialize($response->getContent(), ApiUser::class);
        }

        dd();
        return new SelfValidatingPassport(new UserBadge($user->getUserIdentifier(), fn () => $user),
                    [new PreAuthenticatedUserBadge()],);

    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        dd("authenticate Success");
        // on success, let the request continue
        return null;
    }

    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response
    {

        dd($exception);

        $data = [
            // you may want to customize or obfuscate the message first
            'message' => strtr($exception->getMessageKey(), $exception->getMessageData()),

            // or to translate this message
            // $this->translator->trans($exception->getMessageKey(), $exception->getMessageData())
        ];

        return new JsonResponse($data, Response::HTTP_UNAUTHORIZED);
    }

    // public function start(Request $request, ?AuthenticationException $authException = null): Response
    // {
    //     /*
    //      * If you would like this class to control what happens when an anonymous user accesses a
    //      * protected page (e.g. redirect to /login), uncomment this method and make this class
    //      * implement Symfony\Component\Security\Http\EntryPoint\AuthenticationEntryPointInterface.
    //      *
    //      * For more details, see https://symfony.com/doc/current/security/experimental_authenticators.html#configuring-the-authentication-entry-point
    //      */
    // }
}
