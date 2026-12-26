<?php

namespace Intro\Step51;

class Shelf {
    public function all(): array { return ['Дюна', 'Амели']; }
}
class Counter {
    public function __construct(private Shelf $shelf) {}
    public function total(): int { return count($this->shelf->all()); }
}
$shelf = new Shelf();
$counter = new Counter();
echo $counter->total();
