<?php

namespace App\EventListener;

use Lexik\Bundle\JWTAuthenticationBundle\Event\JWTExpiredEvent;
use Lexik\Bundle\JWTAuthenticationBundle\Event\JWTInvalidEvent;
use Lexik\Bundle\JWTAuthenticationBundle\Event\JWTNotFoundEvent;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class JWTRedirect
{
    public function __construct(
        private UrlGeneratorInterface $router
    ) {}

    public function onJWTExpired(JWTExpiredEvent $event): void
    {
        $this->redirect($event);
    }

    public function onJWTNotFound(JWTNotFoundEvent $event): void
    {
        $this->redirect($event);
    }

    public function onJWTInvalid(JWTInvalidEvent $event): void
    {
        $this->redirect($event);
    }

    /**
     * @param JWTExpiredEvent|JWTNotFoundEvent|JWTInvalidEvent $event
     */
    private function redirect(object $event): void
    {
        $url = $this->router->generate('app_login');
        $response = new RedirectResponse($url);
        
        $event->setResponse($response);
    }
}