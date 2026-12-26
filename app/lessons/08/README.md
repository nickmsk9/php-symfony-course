# 08 · Первый свой контроллер

[PhpStorm и запуск](../../../PHPSTORM-PORTAL.md) · [Курс](http://127.0.0.1:18122/course/advanced.html#08) · [Документация](https://symfony.com/doc/7.4/controller.html)

**Цель.** Раздели URL, PHP-метод и ответ. Создай две независимые страницы в одном контроллере.

Файл в проекте — `app/src/Controller/NewsController.php`.

## Как это работает

Для ленты нужен GET /news. Маршрут описывается атрибутом над методом. Имя news_index пригодится при построении ссылок. Ответ должен быть экземпляром Response.

Атрибут #[Route] — метаданные метода. Symfony считывает их и создаёт таблицу маршрутов. Название метода index можно изменить, сохранив атрибут. Изменение path меняет URL. Изменение name влияет на вызовы генератора ссылок.

Создай файл целиком. В следующих уроках добавляй методы внутрь этого класса, а новые use размещай после namespace до объявления класса. Каждый маршрут с данным именем должен быть объявлен один раз.

use импортирует короткое имя Response. Без него PHP ищет App\Controller\Response. Наследование от AbstractController даёт доступ к render и createNotFoundException, которые понадобятся позже. Сам метод возвращает объект, а отправкой данных занимается Symfony.

## Перед заданием

Создай NewsController.php рядом с HelloController.php. Сначала набери только index. Убедись, что /news работает, затем добавляй about перед последней закрывающей скобкой класса. Маршрут назови about.

## Разбор примера

**PHP · пример**

```php
<?php
declare(strict_types=1);
namespace App\Controller;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
final class NewsController extends AbstractController
{
    #[Route('/news', name: 'news_index', methods: ['GET'])]
    public function index(): Response
    {
        return new Response('Новости');
    }
}
```

## Практика

- [ ] Набери контроллер вручную. Проверь php -l src/Controller/NewsController.php.
- [ ] Открой /news и найди news_index в debug:router.
- [ ] Добавь отдельный метод about с GET /about и текстом о портале.
- [ ] В терминале Mac запусти curl -i -X POST http://127.0.0.1:18122/news и найди заголовок Allow.

## Проверка результата

Сохрани файл. В терминале Mac из корня php-symfony-course выполни

```bash
./study 08
```

**Что проверяет команда**

Доступность GET /news и GET /about. Ограничение метода проверяется отдельно в check.http.

**Ручная проверка**

В lessons/08/check.http выполни GET и POST на /news. В первом ответе найди 200 и «Новости», во втором — 405 и заголовок Allow с GET. Выполни GET /about и найди текст о проекте.

[Запросы для HTTP Client](check.http) · Нажми треугольник слева от запроса. Для переменных ID сначала подставь данные своей базы.

**Критерий готовности**

GET возвращает 200, POST на /news возвращает 405. /about отвечает своим текстом.

**Если результат отличается**

Если POST возвращает 200, проверь methods в атрибуте. Если получаешь 404 и для GET, выполни php bin/console debug:router в web и проверь путь класса и namespace.

**Подсказка**

Если Symfony не видит класс, проверь namespace, каталог и config/routes.yaml.

[← Предыдущий](../07/README.md)  [Следующий →](../09/README.md)
