<?php

namespace App\Model\Playlist;

use App\Model\Song\Songs;
use App\Song\Song;

class Playlist {

    private Songs $songs;
    
    public function __construct(
        private string $title,
        Songs $songs = new Songs()
    ){
        $this->songs = $songs;
    }

    public function getTitle() : string {
        return $this->title;
    }

    public function getSongs() : Songs {
        return $this->getSongs();
    }

    public function addSong(Song $song) : void {
        $this->songs->add($song);
    }
}