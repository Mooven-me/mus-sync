<?php

namespace App\Service\MusicProvider;

use App\Model\Playlist\Playlists;
use App\Model\Provider\ProviderInformations;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag('app.music_providers')]
interface MusicProviderServiceInterface {
    public function getPlaylists() : Playlists;
    public function getProviderInformations() : ProviderInformations;
}