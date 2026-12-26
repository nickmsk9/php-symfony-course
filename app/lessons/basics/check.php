<?php
declare(strict_types=1);
if (!preg_match('/^(?:0?[1-9]|[1-4][0-9]|5[0-6])$/D',$argv[1]??'')) {
    fwrite(STDERR,"Укажи номер задачи от 01 до 56. Например, ./learn 01\n");
    exit(2);
}
$n=sprintf('%02d',(int)$argv[1]);
chdir(__DIR__."/$n");
$expected=rtrim(file_get_contents('expected.txt'),"\r\n");
echo "PHP · $n   app/lessons/basics/$n/task.php\n";
exec('php -d max_execution_time=5 -d memory_limit=96M -d display_errors=1 -d log_errors=0 -d error_reporting=-1 task.php 2>&1 | head -c 8192', $lines);
$actual=rtrim(implode("\n",$lines),"\r\n");
$bad=preg_match('/(?:Fatal error|Parse error|Warning|Deprecated|Notice):/i',$actual);
echo "\nПолучилось\n", $actual===''?'(пусто)':$actual,"\n";
if (!$bad && $actual===$expected) {
    echo "\n✓ Вывод совпал. Проверь себя на других данных в разделе «Маленький опыт».\n";
    exit(0);
}
echo "\nОжидалось\n$expected\n\n";
$help=match(true) {
    str_contains($actual,'Parse error')=>'Проверь кавычки, скобки и точку с запятой в указанной строке и строкой выше.',
    str_contains($actual,'Undefined variable')=>'Проверь имя после $ и присваивание до первого обращения к переменной.',
    str_contains($actual,'Undefined array key')=>'Проверь номер элемента или ключ. Нумерация начинается с нуля.',
    str_contains($actual,'not found')=>'Сверь имя класса, namespace, use и подключение файла.',
    str_contains($actual,'TypeError')=>'Сравни тип аргумента и тип, который ожидает функция.',
    str_contains($actual,'Too few arguments')=>'В круглых скобках вызова не хватает аргумента. Сверь их с объявлением.',
    $actual==='' => 'В выводе пока пусто. Проверь, выполняется ли команда echo или вызывается ли функция.',
    default=>'Сравни строки, пробелы, регистр и порядок значений.'
};
echo "$help\nДо первой правки несовпадение ожидаемо. Сохрани task.php (⌘S) и повтори ./learn $n\n";
exit(1);
