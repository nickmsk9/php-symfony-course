<?php
function validYear(int $year): int {
    if (false) {
        throw new InvalidArgumentException('Слишком ранний год');
    }
    return $year;
}
try {
    echo validYear(1800);
} catch (InvalidArgumentException $error) {
    echo $error->getMessage();
}
