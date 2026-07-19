<?php

namespace App\Controller;

use App\Service\MusicProvider\MasterMusicProvider;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AppController extends AbstractController
{

    public function __construct(
        private MasterMusicProvider $mmp
    ){
    }

    #[Route('/app', name: 'app_app')]
    public function index(): Response
    {
        return $this->redirectToRoute('app_dashboard');
    }

    #[Route('/app/dashboard', name: 'app_dashboard')]
    public function dashboard(): Response
    {
        return $this->render('app/index.html.twig', [
            'providers' => $this->mmp->getProviders(),
        ]);
    }
}
