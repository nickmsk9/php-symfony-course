<?php

namespace Intro\Step52;

interface Source {
    public function all(): array;
}
class Shelf {
    public function all(): array { return ['Дюна', 'Амели']; }
}
function total(Source $source): int {
    return count($source->all());
}
echo total(new Shelf());
