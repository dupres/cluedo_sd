<?php

namespace App\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Rejects API requests that contain empty query parameters (e.g. "?status=").
 */
final class EmptyParameterSubscriber implements EventSubscriberInterface
{
    private const API_PATH_PREFIX = '/api';

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => 'onKernelRequest',
        ];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        // Ignore sub-requests (e.g. error pages rendered internally)
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();
        if (!$this->isApiPath($request->getPathInfo())) {
            return;
        }

        $emptyParameters = $this->findEmptyParameters($request->query->all());
        if ([] === $emptyParameters) {
            return;
        }

        // Same shape as the validation errors returned by #[MapQueryString]
        $violations = array_map(
            static fn (string $name): array => [
                'propertyPath' => $name,
                'title' => 'This value should not be blank.',
            ],
            $emptyParameters
        );

        // Setting a response stops the request here: the controller is never called
        $event->setResponse(new JsonResponse(
            [
                'type' => 'https://symfony.com/errors/validation',
                'title' => 'Validation Failed',
                'status' => Response::HTTP_BAD_REQUEST,
                'detail' => 'Empty query parameters are not allowed: '.implode(', ', $emptyParameters).'.',
                'violations' => $violations,
            ],
            Response::HTTP_BAD_REQUEST,
            ['Content-Type' => 'application/problem+json']
        ));
    }

    private function isApiPath(string $path): bool
    {
        // "/api" or "/api/...", but not "/apix"
        return self::API_PATH_PREFIX === $path || str_starts_with($path, self::API_PATH_PREFIX.'/');
    }

    /**
     * @param array<string, mixed> $parameters
     *
     * @return list<string> Names of the empty parameters (nested ones as "filters[name]")
     */
    private function findEmptyParameters(array $parameters, string $prefix = ''): array
    {
        $empty = [];

        foreach ($parameters as $name => $value) {
            $path = '' === $prefix ? (string) $name : $prefix.'['.$name.']';

            if (is_array($value)) {
                // Parameters like "?ids[]=" are checked too
                $empty = [...$empty, ...$this->findEmptyParameters($value, $path)];
            } elseif ('' === $value) {
                $empty[] = $path;
            }
        }

        return $empty;
    }
}