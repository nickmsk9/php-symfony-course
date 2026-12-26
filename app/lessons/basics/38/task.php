<?php

namespace Intro\Step38;

class Film {
    public string $title = 'Черновик';
    public function rename(string $newTitle): void {
        // Обнови свойство
    }
}
$film = new Film();
$film->rename('Солярис');
echo $film->title;
