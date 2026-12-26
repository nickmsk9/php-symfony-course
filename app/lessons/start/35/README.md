# 35 · Прочитай отправленные данные

[Курс](http://127.0.0.1:18122/course/#35) · [Страница проекта](http://127.0.0.1:18122/shelf/new)

Разреши POST и проверь получение года. Сохранять запись пока рано.

## С чего начать

В контроллере найди именно маршрут shelf_new. Добавь POST рядом с GET. В аргументах create укажи Request. В начале метода вставь проверку способа запроса. Импорт Request уже есть после шага 16.

## Как работает код

Для GET условие isMethod('POST') ложно. PHP пропускает блок и возвращает пустую форму. Для POST условие истинно. Свойство $request->request содержит отправленные поля формы. У поиска было $request->query, потому что он передавал текст в URL.

getString('title') берёт текст, trim удаляет пробелы по краям. getInt('year') получает целое число. Временно выводим только год, чтобы удостовериться в передаче. Команда return завершает метод до строки render ниже.

### app/src/Controller/ShelfController.php

Найди в файле

```
        return $this->render('shelf/show.html.twig', ['film' => $film]);
    }

    #[Route('/shelf/new', name: 'shelf_new', methods: ['GET'])]
    public function create(): Response
    {
        return $this->render('shelf/new.html.twig');
```

Замени найденный фрагмент целиком на

```
        return $this->render('shelf/show.html.twig', ['film' => $film]);
    }

    #[Route('/shelf/new', name: 'shelf_new', methods: ['GET', 'POST'])]
    public function create(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            $title = trim($request->request->getString('title'));
            $year = $request->request->getInt('year');
            return new Response('Получен год: ' . $year);
        }
        return $this->render('shelf/new.html.twig');
```

## Что должно получиться

Заполни форму названием «Контакт» и годом 1997, нажми кнопку. Ожидается «Получен год: 1997». В phpMyAdmin по-прежнему три исходные записи. Вернись к форме обычной ссылкой из списка.

## Попробуй сам

Временно поменяй name="year" в шаблоне на name="date". Почему PHP больше не получает 1997? Верни year в HTML.

## Если не получилось

Если снова 405, проверь список methods у shelf_new. Если получаешь 0, сравни name поля и строку в getInt, затем проверь, что данные читаются из request, а не query.

[Файлы до шага](ДО.md) · [Файлы после шага](ПОСЛЕ.md)

[← Назад](../34/README.md)  [Дальше →](../36/README.md)
