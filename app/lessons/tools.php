<?php
declare(strict_types=1);

function checkThat(bool $ok, string $test, string $fix): void
{
    if (!$ok) throw new RuntimeException("$test. $fix");
    echo "✓ $test\n";
}
function runTool(string $command): string
{
    echo "→ $command\n";
    exec($command.' 2>&1', $lines, $status);
    if ($status !== 0) throw new RuntimeException("Команда завершилась с кодом $status.\n".implode("\n",array_slice($lines,0,18)));
    return implode("\n",$lines);
}
function needFile(string $file): void
{
    if (!is_file($file) || filesize($file)===0) throw new RuntimeException("Файл app/$file не найден или пуст. Создай его и сохрани в IDE.");
    echo "✓ Есть app/$file\n";
    if (str_ends_with($file,'.php')) runTool('php -l '.escapeshellarg($file));
}
function visit(string $path,int $status=200,string $contains=''): string
{
    $ch=curl_init('http://127.0.0.1'.$path);
    curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_TIMEOUT=>10,CURLOPT_HTTPHEADER=>['Host: 127.0.0.1:18122']]);
    $body=curl_exec($ch);
    if ($body===false) throw new RuntimeException(curl_error($ch));
    $actual=curl_getinfo($ch,CURLINFO_RESPONSE_CODE);
    expectValue($actual,$status,"GET $path");
    if ($contains!=='') checkThat(str_contains($body,$contains),"Ответ содержит «{$contains}»",'Проверь данные, которые передаёшь в ответ или шаблон.');
    return $body;
}
function database(): PDO
{
    static $db;
    return $db ??= new PDO('mysql:host=db;dbname=learn_symfony;charset=utf8mb4',getenv('DB_USER'),getenv('DB_PASSWORD'),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
}
function columns(string $table,array $wanted): void
{
    $st=database()->prepare('SELECT column_name FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name=?');
    $st->execute([$table]);
    $missing=array_diff($wanted,$st->fetchAll(PDO::FETCH_COLUMN));
    checkThat(!$missing,"Столбцы $table: ".implode(', ',$wanted),'Не найдены '.implode(', ',$missing).'. Проверь имя таблицы, маппинг и применённые миграции.');
}
function runTests(string $target,int $minimum): void
{
    $file=tempnam(sys_get_temp_dir(),'nick-course-');
    try {
        $log=escapeshellarg($file);
        $cmd="php bin/phpunit --colors=never --fail-on-empty-test-suite --fail-on-skipped --fail-on-incomplete --log-junit $log ".escapeshellarg($target);
        echo runTool($cmd)."\n";
        $count=count(simplexml_load_file($file)->xpath('//testcase'));
        checkThat($count >= $minimum,"Тестов не меньше $minimum","Выполнено $count. Добавь недостающие сценарии.");
    } finally { if (is_file($file)) unlink($file); }
}
function verifyLesson(int $id): void
{
    $sf='php bin/console --no-ansi --no-interaction ';
    $lint='lint:twig templates';
    $schema='doctrine:schema:validate';
    switch ($id) {
        case 7: visit('/hello/Anna',200,'Anna'); visit('/hello/Nick',200,'Nick');visit('/missing-page',404);break;
        case 8: visit('/news'); visit('/about');break;
        case 9: visit('/news/1'); visit('/news/2');visit('/news/3');visit('/news/999',404);visit('/news/abc',404);break;
        case 10:
            visit('/news?q='.rawurlencode('пре'),200,'Премьера');
            visit('/news?q=zz_NotFound_384',200,'Ничего не найдено');break;
        case 11: case 12:
            runTool($sf.$lint);
            foreach (['index','show',...($id===12?['_card']:[])] as $name) needFile("templates/news/$name.html.twig");
            visit('/news',200,'/news/1'); visit('/news/1');
            if ($id===12) {visit('/about');needFile('public/news.css');}
            break;
        case 13:
            needFile('src/Service/Headline.php');
            runTool($sf.'lint:container');
            $h=new App\Service\Headline();
            expectValue($h->preview(str_repeat('ы',81)),str_repeat('ы',80),'80 кириллических символов');
            expectValue($h->preview('Текст'),'Текст','Короткий текст');
            break;
        case 14: runTool($sf.'lint:container');runTool($sf.$lint);visit('/catalog');visit('/catalog/1');visit('/catalog/999999',404);break;
        case 15:
            foreach (['dev'=>'learn_symfony','test'=>'learn_symfony_test'] as $env=>$dbName) {
                $out=runTool($sf."--env=$env dbal:run-sql 'SELECT DATABASE()'");
                checkThat((bool)preg_match('/\\b'.$dbName.'\\b/',$out),"База $env → $dbName","Сверь DATABASE_URL и dbname_suffix.");
            } break;
        case 16:
            needFile('src/Entity/News.php');needFile('src/Repository/NewsRepository.php');
            $news=new App\Entity\News();
            expectValue($news->getId(),null,'Новый объект без id');
            expectValue($news->isPublished(),false,'Черновик');
            checkThat($news->getCreatedAt() instanceof DateTimeImmutable,'Дата создания','Укажи new DateTimeImmutable() в конструкторе.');
            break;
        case 17:
            columns('news',['id','title','body','published','created_at']);runTool($sf.$schema);
            $counts=database()->query('SELECT published, COUNT(*) FROM news GROUP BY published')->fetchAll(PDO::FETCH_KEY_PAIR);
            checkThat(($counts[1]??0)>=2 && ($counts[0]??0)>=1,'Две публикации и черновик','Проверь SELECT id, published FROM news. Не дублируй существующие строки.');
            break;
        case 18: case 19: case 29:
            columns('news',['id','published']);
            $api=$id===29;
            $base=$api?'/api/news':'/news';
            $rows=database()->query('SELECT published, MIN(id) FROM news GROUP BY published')->fetchAll(PDO::FETCH_KEY_PAIR);
            checkThat(isset($rows[0],$rows[1]),'Есть публикация и черновик','Подготовь данные из урока 17.');
            $one=visit($base.'/'.$rows[1]);visit($base.'/'.$rows[0],404);
            $list=visit($base.'?page=1');
            if ($id===19) {
                checkThat(method_exists(App\Repository\NewsRepository::class,'page'),'Метод page','Добавь метод в NewsRepository.');
                visit('/news?q=zz_NotFound_384',200,'Ничего не найдено');
            }
            if ($api) {
                $data=json_decode($one,true,512,JSON_THROW_ON_ERROR);
                $feed=json_decode($list,true,512,JSON_THROW_ON_ERROR);
                checkThat(isset($data['id'],$data['title'],$data['createdAt']) && !array_intersect(['password','roles','email','body'],array_keys($data)),'Поля карточки','Отбери публичные поля явно.');
                checkThat(isset($feed['items'],$feed['page'],$feed['hasNext']) && is_array($feed['items']) && array_is_list($feed['items']),'Формат ленты','Проверь названия полей и array_values.');
            } break;
        case 20: case 21: case 22: case 23:
            runTool($sf.$lint); needFile('src/Form/NewsType.php');
            visit('/news/new',200,'<form');
            if ($id===21) {
                $out=runTool($sf."debug:validator 'App\\Entity\\News'");
                checkThat(str_contains($out,'NotBlank') && str_contains($out,'Length'),'Ограничения News','Проверь атрибуты Assert на полях.');
            }
            if ($id>=22) visit('/manage/news');
            if ($id===23) {
                $routes=json_decode(runTool($sf.'debug:router --format=json'),true,512,JSON_THROW_ON_ERROR);
                foreach (['news_publish','news_delete'] as $r) expectValue($routes[$r]['method']??null,'POST',$r);
            } break;
        case 24: needFile('src/Entity/Category.php');columns('news',['category_id']);runTool($sf.$schema);break;
        case 25: needFile('src/Entity/User.php'); runTool($sf.'lint:yaml config');runTool($sf.$schema);break;
        case 26: visit('/login',200,'<form'); visit('/register',200,'<form');break;
        case 27: case 28:
            visit('/news');visit('/manage/news',302);visit('/news/new',302);
            if ($id===28) {needFile('src/Security/NewsVoter.php');columns('news',['author_id']);}
            break;
        case 30:
            needFile('src/Entity/News.php');
            needFile('src/Service/Publisher.php');
            $news=(new App\Entity\News())->setTitle('Новость')->setBody(str_repeat('а',25));
            $publisher=new App\Service\Publisher();
            expectValue($publisher->publish($news),true,'Первая публикация');
            expectValue($news->isPublished(),true,'Статус');
            expectValue($publisher->publish($news),false,'Повторная публикация');break;
        case 31: echo runTool($sf.'app:news:stats')."\n";break;
        case 32: runTool($sf.$lint);visit('/news');visit('/news?page=2');break;
        case 33: case 34: case 35:
            $file=[33=>'Unit/PublisherTest',34=>'Integration/NewsRepositoryTest',35=>'Functional/NewsTest'][$id];
            needFile("tests/$file.php");
            runTests("tests/$file.php",[33=>3,34=>1,35=>5][$id]);break;
        case 36: case 37:
            $class=$id===36?'Comment':'Favorite';
            needFile("src/Entity/$class.php");runTool($sf.$schema);runTool($sf.$lint);
            if ($id===37) visit('/me/favorites',302);
            break;
        case 38:
            needFile('lessons/38/release.md');
            needFile('tests/Functional/NewsTest.php');
            foreach(['lint:container','lint:yaml config',$lint,$schema] as $command) runTool($sf.$command);
            echo runTool('php bin/phpunit --colors=never')."\n";break;
        case 39: case 40:
            needFile($id===39?'lessons/39/spec.md':'lessons/40/retrospective.md');
            visit('/films');visit('/films?q=test&page=2');
            runTests('tests/Films',8);
            echo runTool('php bin/phpunit --colors=never')."\n";break;
    }
}
