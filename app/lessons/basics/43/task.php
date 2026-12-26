<?php

namespace Intro\Step43;

class FilmYear {
    public static function isClassic(int $year): bool {
        return $year < 2000;
    }
}
var_dump(false);
