<?php

namespace Intro\Step54;

interface Pick { public function pick(array $films): string; }
class FirstPick implements Pick {
    public function pick(array $films): string { return $films[0]; }
}
class LastPick implements Pick {
    public function pick(array $films): string { return $films[count($films) - 1]; }
}
function suggest(Pick $rule): string {
    return $rule->pick(['Дюна', 'Амели', 'Солярис']);
}
echo suggest(new FirstPick());
