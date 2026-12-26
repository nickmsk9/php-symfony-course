<?php
use Cinema48\Film;
spl_autoload_register(function (string $class) {
    // Покажи имя
    require_once __DIR__ . '/Film.php';
});
$a = new Film();
$b = new Film();
echo $b->card();
