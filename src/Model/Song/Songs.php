<?php

namespace App\Model\Song;

use App\Song\Song;
use ArrayIterator;
use IteratorAggregate;
use Traversable;

/**
 * to manage a list of Songs
 */
class Songs implements IteratorAggregate {

    public array $songs = [];

    public function add(Song $song): void
    {
        $this->songs[] = $song;
    }

    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->songs);
    }

    /**
     * to merge two Songs array
     */
    public function merge(Song $songs){
        foreach($songs as $song){
            $this->songs[] = $song;
        }
    }
}