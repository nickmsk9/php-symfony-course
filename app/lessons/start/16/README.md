# 16 · Верни запрос в поле

[Курс](http://127.0.0.1:18122/course/#16) · [Страница проекта](http://127.0.0.1:18122/shelf?q=Дюна)

Сделай так, чтобы после отправки в поле оставалась «Дюна». Проследи путь от q в URL до значения input.

## С чего начать

Изменения затронут две части. В PHP подключи Request, прими его в index, прочитай q и передай в render. В шаблоне добавь value. Вноси правки сверху вниз, затем обнови сайт.

## Как работает код

Request — объект с данными текущего запроса. Строка use сообщает PHP полное имя класса. Когда Symfony видит Request $request у метода контроллера, он сам передаёт объект. Его свойство query содержит параметры после ?. Метод getString('q') берёт строку или пустой текст, если параметра нет.

Прочитай выражение изнутри. Получили «  Дюна  », функция trim убрала пробелы по краям, $query хранит «Дюна». Ключ 'query' передаёт её в Twig. Атрибут value показывает текст в поле. q задаёт имя при отправке, value — что видеть при загрузке.

### app/src/Controller/ShelfController.php

Найди в файле

```
namespace App\Controller;
```

Замени найденный фрагмент целиком на

```
namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
```

### app/src/Controller/ShelfController.php

Найди в файле

```
    public function index(): Response
```

Замени найденный фрагмент целиком на

```
    public function index(Request $request): Response
```

### app/src/Controller/ShelfController.php

Найди в файле

```
        $owner = 'Никита';
```

Замени найденный фрагмент целиком на

```
        $owner = 'Никита';
        $query = trim($request->query->getString('q'));
```

### app/src/Controller/ShelfController.php

Найди в файле

```
            'films' => $films,
```

Замени найденный фрагмент целиком на

```
            'films' => $films,
            'query' => $query,
```

### app/templates/shelf/index.html.twig

Найди в файле

```
    <label>Название <input name="q"></label>
```

Замени найденный фрагмент целиком на

```
    <label>Название <input name="q" value="{{ query }}"></label>
```

## Что должно получиться

Отправь «  Дюна  » с пробелами по краям. В поле останется «Дюна», под ним три фильма. Открой /shelf без параметров — поле пустое.

## Попробуй сам

Предскажи результат для /shelf?q=Амели и проверь его прямым переходом. Найди три разных написания имени в цепочке q, $query и {{ query }}.

## Если не получилось

Если поле пусто, проверь совпадение q в name и getString, затем query в render и value. Если Request не найден, проверь use в верхней части PHP.

[Файлы до шага](ДО.md) · [Файлы после шага](ПОСЛЕ.md)

[← Назад](../15/README.md)  [Дальше →](../17/README.md)
