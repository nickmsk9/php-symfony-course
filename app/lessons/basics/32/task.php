<?php
function heading(string $name = 'Список'): string {
    return $name;
}
echo heading() . PHP_EOL;
echo heading('Избранное');
