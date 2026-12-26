<?php

namespace Intro\Step37;

class Film {
    public string $title = '';
    public function label(): string {
        return 'Фильм';
    }
}
$a = new Film();
$a->title = 'Дюна';
$b = new Film();
$b->title = 'Амели';
echo $a->label() . PHP_EOL . $b->label();
