<?php
declare(strict_types=1);
require dirname(__DIR__).'/vendor/autoload.php';
chdir(dirname(__DIR__));
if (!preg_match('/^(?:0?[1-9]|[12][0-9]|3[0-9]|40)$/D',$argv[1]??'')) {
    fwrite(STDERR,"Укажи номер 01–40. Пример: php lessons/check.php 01\n"); exit(2);
}
$n = sprintf('%02d', (int)$argv[1]);
require __DIR__.'/tools.php';
function expectValue(mixed $actual, mixed $expected, string $test): void {
    if ($actual !== $expected) {
        throw new RuntimeException($test.'. Ожидалось '.var_export($expected,true).', получено '.var_export($actual,true));
    }
    echo "✓ $test\n";
}
function rejected(callable $fn): bool {
    try { $fn(); } catch (InvalidArgumentException $e) { return true; }
    return false;
}
try {
    if (in_array($n,['02','03','04','05'],true)) {
        runTool("php -l lessons/$n/task.php");
        require __DIR__."/$n/task.php";
    }
    switch ($n) {
        case '01':
            runTool('php -l lessons/01/task.php');
            $out=runTool('php lessons/01/task.php');
            $lines=preg_split('/\R/u',trim($out));
            expectValue(count($lines),2,'Две строки вывода');
            expectValue((bool)preg_match('/^Привет,\s*(?!Гость!)[^!]+!$/u',$lines[0]),true,'Приветствие с твоим именем вместо Гость');
            expectValue((bool)preg_match('/^Мой город\s*[—–-]\s*\S/u',$lines[1]),true,'Строка «Мой город — …»');
            break;
        case '02':
            foreach ([[15000,10,13500],[101,10,90],[20,0,20],[20,100,0]] as [$p,$s,$r]) {
                ob_start(); try { $actual=total($p,$s); } finally { $printed=ob_get_clean(); }
                expectValue($printed,'','Функция не печатает результат');
                expectValue($actual,$r,"Цена $p, скидка $s%");
            }
            foreach ([[-1,0],[10,-1],[1,101]] as [$p,$s]) expectValue(rejected(fn()=>total($p,$s)),true,"Отклонены $p и $s");
            break;
        case '03':
            $a=['published'=>true,'title'=>'A'];
            $b=['published'=>false,'title'=>'B'];
            expectValue(publishedTitles([$a,$b,['title'=>'В','published'=>true],$a]),['A','В','A'],'Порядок, дубликаты и фильтр');
            expectValue(publishedTitles([]),[],'Пустая лента');
            break;
        case '04':
            $a=new Article(' Текст '); $b=new Article('Б');
            expectValue($a->title(),'Текст','Пробелы по краям');
            expectValue($a->isPublished(),false,'Черновик');
            $a->publish();
            expectValue([$a->isPublished(),$b->isPublished()],[true,false],'Независимые объекты');
            expectValue(rejected(fn()=>new Article(' ')),true,'Пустой заголовок');
            $a->unpublish();
            expectValue($a->isPublished(),false,'Снятие с публикации');
            break;
        case '05':
            foreach ([3,0] as $len) {
                $source=new class($len) implements Source {
                    public function __construct(private int $n){}
                    public function all():array {return array_fill(0,$this->n,'А');}
                };
                expectValue((new Feed($source))->count(),$len,"Источник из $len элементов");
            }
            expectValue((new Feed(new DemoSource()))->count(),2,'Демонстрационный источник');
            break;
        case '06':
            needFile('src/Service/Headline.php');
            $service=new App\Service\Headline();
            expectValue($service->clean('  Мой   фильм  '),'Мой фильм','Повторные пробелы');
            expectValue($service->clean('   '),'','Пустой заголовок');
            break;
        default: verifyLesson((int)$n);
    }
    echo "Урок $n · автопроверка пройдена. Теперь выполни ручную проверку в уроке.\n";
} catch (Throwable $e) {
    fwrite(STDERR,"Урок $n · проверь решение. ".$e->getMessage()."\n");
    exit(1);
}
