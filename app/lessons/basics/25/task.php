<?php
$position = mb_stripos('Дюна', 'дю');
if ($position) {
    echo 'Нашли';
} else {
    echo 'Нет';
}
