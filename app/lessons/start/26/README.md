# 26 · Подключи сервис к списку

[Курс](http://127.0.0.1:18122/course/#26) · [Страница проекта](http://127.0.0.1:18122/shelf)

Пусть index запрашивает фильмы у Shelf. Посмотри, как Symfony создаёт нужный объект вместо ручного new.

## С чего начать

Открой ShelfController.php. Добавь use рядом с остальными импортами. В скобках index уже есть Request. После запятой укажи второй аргумент Shelf $shelf и вызови его метод all.

## Как работает код

Строка use App\Service\Shelf позволяет писать короткое Shelf. Она сама не создаёт объект. Тип Shelf у аргумента метода сообщает Symfony, какой объект нужен. В config/services.yaml правило App\ загружает классы из src, а autowire разрешает подбор по типу.

При запросе /shelf Symfony передаёт в index два объекта. Из $request получаем ввод посетителя, у $shelf запрашиваем массив. Стрелка -> вызывает all(), который возвращает три фильма. Дальнейшая фильтрация остаётся прежней.

### app/src/Controller/ShelfController.php

Найди в файле

```
namespace App\Controller;
```

Замени найденный фрагмент целиком на

```
namespace App\Controller;

use App\Service\Shelf;
```

### app/src/Controller/ShelfController.php

Найди в файле

```
    public function index(Request $request): Response
```

Замени найденный фрагмент целиком на

```
    public function index(Request $request, Shelf $shelf): Response
```

### app/src/Controller/ShelfController.php

Найди в файле

```
        $films = self::FILMS;
```

Замени найденный фрагмент целиком на

```
        $films = $shelf->all();
```

Терминал Mac · корень php-symfony-course

```bash
docker compose exec web php bin/console debug:autowiring Shelf
```

## Что должно получиться

Временно подмени название первого фильма только в Service/Shelf.php. В списке оно изменится. В карточке останется старое название, потому что она ещё использует константу контроллера. Верни «Солярис».

## Попробуй сам

В терминале Mac выполни docker compose exec web php bin/console debug:autowiring Shelf. Найди полное имя класса. Какое слово в методе index позволило его подобрать?

## Если не получилось

Если ошибка называет App\Controller\Shelf, скорее всего отсутствует use App\Service\Shelf. Если класс не найден, проверь имя и каталог из прошлого шага.

[Файлы до шага](ДО.md) · [Файлы после шага](ПОСЛЕ.md)

[← Назад](../25/README.md)  [Дальше →](../27/README.md)
