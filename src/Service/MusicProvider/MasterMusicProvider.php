<?php

namespace App\Service\MusicProvider;

use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

class MasterMusicProvider {

    public function __construct(
        #[AutowireIterator('app.music_providers')]
        private iterable $providers,
    ){
    }

    public function getProviders() : iterable {
        return $this->providers;
    }
}