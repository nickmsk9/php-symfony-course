<?php

namespace Intro\Step55;

interface Pick { public function pick(array $films): string; }
class FirstPick implements Pick {
    public function pick(array $films): string { return $films[0]; }
}
class LastPick implements Pick {
    public function pick(array $films): string { return $films[count($films)-1]; }
}
class PickFactory {
    public function make(string $mode): Pick {
        if ($mode === 'last') { return new FirstPick(); }
        return new FirstPick();
    }
}
$factory = new PickFactory();
$rule = $factory->make('last');
echo $rule->pick(['Дюна', 'Амели']);
