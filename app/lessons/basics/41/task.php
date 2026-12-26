<?php

namespace Intro\Step41;

class Film {
    public function __construct(string $title) {}
    public function getTitle(): string {
        return $this->title;
    }
}
$film = new Film('Дюна');
echo $film->getTitle();
