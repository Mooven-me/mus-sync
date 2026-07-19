<?php

namespace App\Service\MusicProvider;

use App\Entity\MusicProviderCredential;
use App\Entity\User;
use App\Exception\ExpiredTokenException;
use App\Model\Playlist\Playlists;
use App\Model\Provider\ProviderInformations;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use LogicException;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

#[AutoconfigureTag('app.music_providers')]
abstract class MusicProviderService {

    protected User $user;

    public function __construct(
        Security $security,
        private HttpClientInterface $httpClient,
        protected ClientRegistry $clientRegistry,
        protected EntityManagerInterface $em,
    ){
        $this->user = $security->getUser();
    }

    public function isConnected() : bool {
        return !empty($this->user) && !empty($this->user->getMusicProviderCredential($this->getCredentialClass()));
    }

    /**
     * to get the access token of the current music provider
     */
    protected function getCredential() : MusicProviderCredential {
        return $this->user->getMusicProviderCredential($this->getCredentialClass());
    }

    /**
     * Authenticated fetch
     * Wrapper that is used by the children classes to fetch the ressources.
     * It Automatically handle user login and refresh the token.
     */
    public function fetch(string $method, string $url, array $options = [], int $tryCount = 0) : ResponseInterface {
        if(!$this->isConnected()) {
            throw new LogicException('This function need the user to be connected');
        }

        try {
            $result = $this->httpClient->request($method, $url, $options);
            $result->getHeaders(); // to not make the request async to get the error instantly, otherwise the try catch does not catch anything
            return $result;
        }catch(ClientExceptionInterface $e){
            if ($e->getResponse()->getStatusCode() === 401) {
                if ($tryCount >= 1) {
                    throw new ExpiredTokenException('Token expired and could not be refreshed.', 0, $e);
                }

                $this->refreshAccessToken();
                
                return $this->fetch($method, $url, $options, $tryCount + 1);
            }

            throw $e;
        }
    }

    /**
     * to refresh the access token automatically
     */
    protected function refreshAccessToken() : void {
        $provider = $this->user->getMusicProviderCredential($this->getCredentialClass());
        $client = $this->clientRegistry->getClient($this->getOAuthClientName());

        $accessToken = $client->refreshAccessToken($provider->getRefreshToken(), $this->refreshAccessTokenOptions());

        $provider->setToken($accessToken->getToken());
        $provider->setRefreshToken($accessToken->getRefreshToken());

        $this->em->flush();
    }
    
    /**
     * to fetch every playlists of the current provied of the current user
     */
    abstract public function getPlaylists() : Playlists;

    /**
     * override this method to set dedicated refreshToken options when refreshing
     */
    protected function refreshAccessTokenOptions() : array {
        return [];
    }

    /**
     * @return string the related MusicProviedCredental class string
     */
    abstract protected function getCredentialClass() : string;

    /**
     * @return ProviderInformations the information about the provider that can be displayed using twig
     */
    abstract public function getProviderInformations() : ProviderInformations;

    /**
     * @return string the OAuth client name specified in the knpu config file
     */
    abstract protected function getOAuthClientName() : string;
}