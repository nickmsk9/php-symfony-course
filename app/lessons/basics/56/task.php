<?php

namespace Intro\Step56;

class Shelf {
    public function __construct(private array $films) {}
    public function before(int $year): array {
        return [];
    }
}
$shelf = new Shelf([
    ['title' => 'Солярис', 'year' => 1972],
    ['title' => 'Амели', 'year' => 2001],
    ['title' => 'Дюна', 'year' => 2021],
]);
echo implode(', ', $shelf->before(2010)) . PHP_EOL;
echo count($shelf->before(1972));
