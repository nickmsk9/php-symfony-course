# 20 · Создание новости

[PhpStorm и запуск](../../../PHPSTORM-PORTAL.md) · [Курс](http://127.0.0.1:18122/course/advanced.html#20) · [Документация](https://symfony.com/doc/7.4/forms.html)

**Цель.** Проведи одну статью через заполнение формы, сохранение и перенаправление. Научись видеть три запроса по отдельности.

Файл в проекте — `app/src/Form/NewsType.php`.

## Как это работает

В news.php ты вручную читал $_POST и вызывал INSERT. Форма Symfony связывает поля запроса со свойствами News. На GET выводится пустая форма. После POST handleRequest переносит данные в объект, isValid проверяет его, persist регистрирует новый объект, flush записывает изменения.

GET создаёт пустой объект и форму. POST приносит значения полей. handleRequest связывает поля и объект, isSubmitted отличает отправленную форму, isValid учитывает ошибки. Проверяй их именно в таком порядке через &&.

Сгенерируй форму командой php bin/console make:form NewsType News. В buildForm оставь title и body. Для работы на этом этапе используй только локальные тестовые данные. В следующем модуле закроешь управление авторизацией.

persist ставит новую сущность на учёт в Doctrine. При flush формируется и выполняется INSERT. Ответ 303 заставляет браузер перейти к другому адресу методом GET. Повторное обновление этой страницы не отправляет исходную форму ещё раз.

## Перед заданием

В PhpStorm открой одновременно NewsType и News. Сопоставь title с setTitle, body с setBody. Не добавляй дату и published в форму. В браузере открой инструменты разработчика → Network, включи сохранение журнала при переходах.

## Разбор примера

**PHP · пример**

```php
#[Route('/news/new', name: 'news_new', methods: ['GET', 'POST'])]
public function create(Request $request, EntityManagerInterface $em): Response
{
    $item = new News();
    $form = $this->createForm(NewsType::class, $item);
    $form->handleRequest($request);
    if ($form->isSubmitted() && $form->isValid()) {
        $em->persist($item);
        $em->flush();
        return $this->redirectToRoute('news_index', [], 303);
    }
    return $this->render('news/form.html.twig', ['form' => $form]);
}
```

## Практика

- [ ] Импортируй App\Entity\News, App\Form\NewsType и Doctrine\ORM\EntityManagerInterface в NewsController.
- [ ] Сделай create и создай form.html.twig с form_start(form), form_widget(form), кнопкой submit и form_end(form) внутри двойных скобок для функций Twig.
- [ ] Заполни форму. Во вкладке Network найди POST, 303 и GET.
- [ ] Проверь в базе черновик и обнови страницу. Вторая запись появиться не должна.

## Проверка результата

Сохрани файл. В терминале Mac из корня php-symfony-course выполни

```bash
./study 20
```

**Что проверяет команда**

Наличие NewsType, корректность синтаксиса Twig и доступность GET /news/new с HTML-формой. Данные не отправляются.

**Ручная проверка**

Введи уникальный заголовок «Урок 20 тест» и длинный текст. Нажми «Сохранить». Найди POST со статусом 303, затем GET со статусом 200. Обнови страницу дважды и выполни SELECT id, published FROM news WHERE title='Урок 20 тест'. Нужна одна строка со статусом 0.

[Запросы для HTTP Client](check.http) · Нажми треугольник слева от запроса. Для переменных ID сначала подставь данные своей базы.

**Критерий готовности**

Сохранена одна строка с published=0. В публичной ленте она не отображается.

**Если результат отличается**

Если сервер возвращает форму снова, покажи form_errors и проверь названия полей. Если сохранение прошло, но записи нет в ленте, проверь её статус в базе.

**Подсказка**

Для кнопки напиши обычный HTML `<button>`Сохранить`</button>`. Скрытые поля добавит form_end.

[← Предыдущий](../19/README.md)  [Следующий →](../21/README.md)
