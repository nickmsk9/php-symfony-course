<?php

namespace Intro\Step40;

class Film {
    private string $title;
    public function __construct(string $title) {
        $this->title = $title;
    }
    public function getTitle(): string {
        return $this->title;
    }
}
$film = new Film('Дюна');
echo '?';
