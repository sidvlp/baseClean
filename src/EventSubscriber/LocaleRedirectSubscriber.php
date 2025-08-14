<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

readonly class LocaleRedirectSubscriber implements EventSubscriberInterface
{
    /**
     * @param string[] $supportedLocales
     */
    public function __construct(
        private string $defaultLocale,
        private array $supportedLocales
    ) {
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();

        $path         = $request->getPathInfo();
        $segments     = explode('/', trim($path, '/'));
        $firstSegment = $segments[0] ?? '';

        // Wenn eine locale angegeben wird, die nicht supported wird
        if ($firstSegment && !\in_array($firstSegment, $this->supportedLocales, true) && $this->looksLikeLocale($firstSegment)) {
            $cleanSegments = \array_slice($segments, 1);
            $cleanPath     = implode('/', $cleanSegments);
            $newPath       = '/'.$this->getBestLocale($request).($cleanPath ? '/'.$cleanPath : '');
            $event->setResponse(new RedirectResponse($newPath));

            return;
        }

        // Wenn keine locale angegeben wird, setze die Browserlocale und und sonst default
        if (!\in_array($firstSegment, $this->supportedLocales, true)) {
            $bestLocale  = $this->getBestLocale($request);
            $newSegments = array_merge([$bestLocale], $segments);
            $newPath     = '/'.implode('/', $newSegments);
            $event->setResponse(new RedirectResponse($newPath));
        }
    }

    private function getBestLocale(Request $request): string
    {
        return $request->getPreferredLanguage($this->supportedLocales) ?? $this->defaultLocale;
    }

    private function looksLikeLocale(string $value): bool
    {
        return preg_match('/^[a-z]{2}([-_][A-Z]{2})?$/', $value) === 1;
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => ['onKernelRequest'],
        ];
    }
}
