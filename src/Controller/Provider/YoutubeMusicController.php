<?php

namespace App\Controller\Provider;

use App\Entity\MusicProvider\YoutubeMusicCredential;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use KnpU\OAuth2ClientBundle\Client\Provider\GoogleClient;
use Symfony\Component\HttpFoundation\Response;
use Override;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class YoutubeMusicController extends ProviderAbstractController {

    #[Override]
    #[Route(path:"/connect/youtube-music", name:"connect_youtube-music")]
    public function connectAction(ClientRegistry $clientRegistry): Response
    {
        return $clientRegistry
            ->getClient('google')
            ->redirect([
                'openid', 
                'profile', 
                'email',
                'https://www.googleapis.com/auth/youtube.readonly'
            ], 
            [
                'access_type' => 'offline',
                'prompt'      => 'consent'
            ]);
    }

    #[Override]
    #[Route(path:"/connect/youtube-music/check", name:"connect_youtube_music_check")]
    public function connectCheckAction(Request $request, ClientRegistry $clientRegistry, EntityManagerInterface $em): Response
    {
        try{
            /** @var User $user */
            $user = $this->getUser();
            /** @var GoogleClient $client */
            $client = $clientRegistry->getClient('google');

            // tokens
            $token = $client->getAccessToken();
            $accessToken = $token->getToken();
            $refreshToken = $token->getRefreshToken();

            if(empty($refreshToken)){
                throw new Exception('refresh token not given');
            }

            if(empty($accessToken)){
                throw new Exception('access token not given');
            }

            // save the access token in the user
            $youtubeMusicCredential = new YoutubeMusicCredential();
            $youtubeMusicCredential->setToken($accessToken);
            $youtubeMusicCredential->setRefreshToken($refreshToken);

            // link to the user
            $user->addMusicProviderCredential($youtubeMusicCredential);

            // persist
            $em->persist($youtubeMusicCredential);
            $em->flush();

            return $this->redirectToRoute('app_dashboard');
        }catch(Exception $e){
            return new Response($e->getMessage());
        }
    }
}