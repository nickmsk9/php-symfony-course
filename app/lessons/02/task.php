<?php
declare(strict_types=1);
function total(int $price, int $percent): int
{
    return $price; // TODO: проверка аргументов и расчёт скидки
}
if (realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    echo total(15000, 10), PHP_EOL;
}
