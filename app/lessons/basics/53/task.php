<?php

namespace Intro\Step53;

class FilmRepository {
    private array $titles = [4 => 'Дюна', 7 => 'Амели'];
    public function find(int $id): ?string {
        return null;
    }
}
$repo = new FilmRepository();
echo $repo->find(7) . PHP_EOL;
echo $repo->find(99) ?? 'Не найдено';
