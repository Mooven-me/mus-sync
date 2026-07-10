<?php

namespace App\Model;

use App\Model\Song\Songs;
use App\Song\Song;

class Playlist {

    private string $title;
    private Songs $songs;
    
    public function construct(
        string $name,
        Songs $songs = new Songs()
    ){
        $this->songs = $songs;
        $this->$name = $name;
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