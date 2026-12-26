# 41 · Первый автоматический тест

[Курс](http://127.0.0.1:18122/course/#41) · [Страница проекта](http://127.0.0.1:18122/shelf/about)

Научи PHP самостоятельно открывать страницу описания и проверять, что она работает. Для этого теста фильмы в тестовой базе не нужны.

## С чего начать

Создай app/tests/ShelfTest.php. Открой рядом существующий HelloTest.php. Сравни namespace и строку use. Для запуска используй команду под примером во вкладке Mac из папки php-symfony-course.

## Как работает код

PHPUnit находит в классе публичные методы с началом test. WebTestCase даёт клиент для отправки запросов внутрь Symfony. Вызов static::createClient() создаёт этот клиент. Переменная $client хранит его, а request посылает GET к уже знакомому маршруту.

Проверка assertResponseIsSuccessful требует успешного ответа. assertSelectorTextContains ищет фразу в элементе body. Код 200 сам по себе не доказывает, что пользователь увидел нужный текст. Поэтому тест проверяет и статус, и содержимое.

### app/tests/ShelfTest.php

Создай файл со следующим содержимым

```
<?php

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ShelfTest extends WebTestCase
{
    public function testAboutPage(): void
    {
        $client = static::createClient();
        $client->request('GET', '/shelf/about');
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('body', 'фильмы для вечера');
    }
}
```

Терминал Mac · корень php-symfony-course

```bash
docker compose exec web php bin/phpunit tests/ShelfTest.php
```

## Что должно получиться

Выполни команду теста. Найди OK и 1 test. Замени только ожидаемую фразу в тесте на «несуществующая фраза». Повтори запуск, найди ошибку и номер строки. Верни исходное ожидание и получи OK.

## Попробуй сам

Почему тест с неправильным ожиданием полезен? Объясни, как ты убедился, что PHPUnit действительно запускает этот файл.

## Если не получилось

Если команда пишет No tests executed, проверь Test в конце имени класса, test в начале метода и расширение .php. Если менял текст описания раньше, согласуй ожидание с реальным текстом.

[Файлы до шага](ДО.md) · [Файлы после шага](ПОСЛЕ.md)

[← Назад](../40/README.md)  [Дальше →](../42/README.md)
