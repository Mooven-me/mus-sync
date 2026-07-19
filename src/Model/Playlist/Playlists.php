<?php

namespace App\Model\Playlist;

use ArrayIterator;
use IteratorAggregate;
use Traversable;

/**
 * to manage a list of Playlist
 * @implements IteratorAggregate<int,Playlist>
 */
class Playlists implements IteratorAggregate {

    public array $playlists = [];

    public function add(Playlist $song): void
    {
        $this->playlists[] = $song;
    }

    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->playlists);
    }

    /**
     * to merge two Playlists array
     */
    public function merge(Playlists $playlists) : void{
        foreach($playlists as $playlist){
            $this->playlists[] = $playlist;
        }
    }
}