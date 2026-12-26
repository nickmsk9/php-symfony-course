<?php
function label($title) {
    echo 'Фильм: ' . $title;
}
$result = label('Дюна');
echo '[' . $result . ']';
