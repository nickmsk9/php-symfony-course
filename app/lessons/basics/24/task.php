<?php
$films = ['Дюна', 'Оно', 'Амели'];
$found = [];
foreach ($films as $film) {
    if (mb_strlen($film) >= 4) {
        // Сохрани совпадение
    }
}
echo count($found);
