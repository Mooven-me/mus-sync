<?php

namespace App\Song;

class Song {
    private string $title;
    private string $cover;

    public function __construct(
        string $title,
        string $cover
    ){
        $this->title = $title;
        $this->cover = $cover; 
    }

    public function getTitle() : string {
        return $this->title;
    }

    public function getCover() : string {
        return $this->cover;
    }
}