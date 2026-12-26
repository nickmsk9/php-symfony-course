<?php

namespace Intro\Step39;

class Film {
    public string $title = '';
    public function __construct(string $title) {
        // Сохрани значение
    }
}
$film = new Film('Амели');
echo $film->title;
