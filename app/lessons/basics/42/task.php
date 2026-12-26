<?php

namespace Intro\Step42;

class Film {
    private bool $watched = false;
    public function markWatched(): void {
        // Поменяй состояние
    }
    public function isWatched(): bool {
        return $this->watched;
    }
}
$a = new Film();
$b = new Film();
$a->markWatched();
var_dump($a->isWatched());
var_dump($b->isWatched());
