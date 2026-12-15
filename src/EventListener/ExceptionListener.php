<?php

namespace App\EventListener;

use App\Exception\EntityNotFound;
use Exception;
use ReflectionAttribute;
use ReflectionClass;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\KernelEvents;
use Throwable;

#[AsEventListener]
class ExceptionListener implements EventSubscriberInterface
{
    public function handleException(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();
        if ($this->supportedException($exception)) {
            $attribute = $this->getAttribute($exception);

            $response = new JsonResponse(
                [
                    'error' => $exception->getMessage(),
                    'code' => $attribute->getStatusCode()
                ],
                $attribute->getStatusCode()
            );

            $response->headers->set('Content-Type', 'text/plain; charset=utf-8');

            $event->setResponse($response);
        } elseif ($exception instanceof HttpExceptionInterface) {
            $matchClass = ['NotFound'];
            preg_match('/\b(?:Author|Publisher|Genre|Language)\b/', $exception->getMessage(), $matchClass);
            $class = 'App\Entity\\' . count($matchClass) > 1 ? [1] : [0]; // 0 = NotFound, 1 = Any found class from the regex
            match ($exception->getStatusCode()) {
                404 => throw new EntityNotFound($class),
                default => throw $exception
            };
        }
    }

    private function getAttribute(Throwable $exception): ?object
    {
        $reflectionClass = new ReflectionClass($exception);
        $attr = $reflectionClass->getAttributes();
        $instances = array_map(fn(ReflectionAttribute $attribute) => $attribute->newInstance(), $attr);
        $supported = array_filter($instances, function (object $attribute) {
            $interfaces = class_implements($attribute);
            return in_array('App\Interface\StatusCodeProvider', $interfaces);
        });

        if (count($supported) === 0) {
            return null;
        }

        return $supported[array_key_first($supported)];
    }

    private function supportedException(Throwable $exception): bool
    {
        return $this->getAttribute($exception) !== null;
    }

    public static function getSubscribedEvents(): array
    {
        return [KernelEvents::EXCEPTION => 'handleException'];
    }
}
