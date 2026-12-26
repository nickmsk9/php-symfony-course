<?php
declare(strict_types=1);
function publishedTitles(array $rows): array
{
    return []; // TODO: вернуть заголовки опубликованных новостей
}
if (realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    $rows = [['title'=>'Кино','published'=>true], ['title'=>'План','published'=>false]];
    print_r(publishedTitles($rows));
}
