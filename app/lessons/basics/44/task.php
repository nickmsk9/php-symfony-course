<?php

namespace Intro\Step44;

class Film {
    public function __construct(private string $title, private int $year) {}
    public function card(): string {
        return '';
    }
}
$film = new Film('Солярис', 1972);
echo $film->card();
