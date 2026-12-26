<?php
// Добавь импорт
require_once __DIR__ . '/Film.php';
$film = new Film();
echo $film->card();
