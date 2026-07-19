<?php

namespace App\Service\MusicProvider;

use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

class MasterMusicProvider {

    public function __construct(
        /** @var iterable<MusicProviderServiceInterface> */
        #[AutowireIterator('app.music_providers')]
        private iterable $providers,
    ){
    }

    /**
     * @return iterable<int, MusicProviderService>
     */
    public function getProviders() : iterable {
        return $this->providers;
    }
}