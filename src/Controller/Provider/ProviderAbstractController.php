<?php

namespace App\Controller\Provider;

use Doctrine\ORM\EntityManagerInterface;
use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

abstract class ProviderAbstractController extends AbstractController {
    abstract public function connectAction(ClientRegistry $clientRegistry) : Response;
    abstract public function connectCheckAction(Request $request, ClientRegistry $clientRegistry, EntityManagerInterface $em) : Response;
}