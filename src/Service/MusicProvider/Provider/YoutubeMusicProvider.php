<?php

namespace App\Service\MusicProvider\Provider;

use App\Entity\MusicProvider\YoutubeMusicCredential;
use App\Model\Playlist\Playlist;
use App\Model\Playlist\Playlists;
use App\Model\Provider\ProviderInformations;
use App\Service\MusicProvider\MusicProviderService;
use Override;

class YoutubeMusicProvider extends MusicProviderService {

    #[Override]
    protected function getCredentialClass() : string {
        return YoutubeMusicCredential::class;
    }

    #[Override]
    protected function getOAuthClientName(): string
    {
        return 'google';
    }

    #[Override]
    public function getProviderInformations(): ProviderInformations
    {
        return new ProviderInformations(
            "Youtube Music", 
            "youtube-music",
            "#FF3333", 
            "https://upload.wikimedia.org/wikipedia/commons/thumb/6/6a/Youtube_Music_icon.svg/960px-Youtube_Music_icon.svg.png");
    }

    #[Override]
    public function getPlaylists(): Playlists
    {
        $response = $this->fetch('GET', 'https://www.googleapis.com/youtube/v3/playlists', [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->getCredential()->getToken()
            ],
            'query' => [
                'part' => 'snippet',
                'mine' => 'true'
            ]
        ]);

        $response = $response->toArray();
        $playlists = new Playlists();

        foreach($response['items'] as $rawPlaylist){
            $playlists->add(new Playlist($rawPlaylist['snippet']['title']));
        }

        return $playlists;
    }

    #[Override]
    protected function refreshAccessTokenOptions(): array
    {
        return [
            ['scopes' => 'offline_access']
        ];
    }
}