# 15 · MySQL и Doctrine

[PhpStorm и запуск](../../../PHPSTORM-PORTAL.md) · [Курс](http://127.0.0.1:18122/course/advanced.html#15) · [Документация](https://symfony.com/doc/7.4/doctrine.html)

**Цель.** Раздели три понятия — сервер MySQL, выбранную базу и окружение Symfony. Проверь соединение до изменения таблиц.

Файл в проекте — `app/config/packages/doctrine.yaml`.

## Как это работает

В старом проекте соединение создавалось в incs/db.php. Здесь Compose передаёт DATABASE_URL, а Doctrine DBAL получает соединение по конфигурации. Внутри сети имя сервера db. ORM сопоставляет строки таблицы объектам.

Один сервер MySQL может обслуживать несколько баз. Внутри сети контейнер web видит сервер под именем db. Соединение выбирает базу из DATABASE_URL. Для тестов Symfony добавляет суффикс _test через настройки Doctrine.

Сейчас не меняй настройки. Проверь, какую базу видит каждый режим. В phpMyAdmin просмотри структуру обеих баз. Для получения пароля на Mac из корня проекта выполни `./db-password`. Логин nick.

SELECT DATABASE() выполняется на сервере и показывает фактически выбранную базу. Имя файла .env и строка в редакторе сами по себе этого не доказывают. Значение переменной уже может быть передано контейнеру извне.

## Перед заданием

В PhpStorm открой compose.yaml рядом с app/config/packages/doctrine.yaml. Найди DATABASE_URL и секцию when@test. Не вставляй реальные пароли в заметки. В терминале Mac запусти ./study 15.

## Разбор примера

**web · терминал контейнера**

```bash
php bin/console dbal:run-sql 'SELECT DATABASE() AS db'
```

**web · терминал контейнера**

```bash
php bin/console dbal:run-sql 'SELECT DATABASE() AS db' --env=test
```

**web · терминал контейнера**

```bash
php bin/console doctrine:migrations:status
```

## Практика

- [ ] Открой config/packages/doctrine.yaml и найди url и dbname_suffix.
- [ ] Запусти оба SELECT. Запиши имена в заметки.
- [ ] В phpMyAdmin найди обе базы и выполни SELECT 2 + 3 AS result.
- [ ] Проверь статус миграций и объясни роль таблицы истории.

## Проверка результата

Сохрани файл. В терминале Mac из корня php-symfony-course выполни

```bash
./study 15
```

**Что проверяет команда**

Выполняет два SELECT через консоль Symfony и сравнивает реальные имена баз с ожидаемыми.

**Ручная проверка**

В phpMyAdmin слева выбери learn_symfony, затем вкладку SQL. Выполни SELECT DATABASE() AS db, 2+3 AS result. Получи learn_symfony и 5. Повтори для learn_symfony_test. Сравни с терминалом.

**Критерий готовности**

Для разработки выбрана learn_symfony, для тестов learn_symfony_test. SQL возвращает 5.

**Если результат отличается**

Если видишь Unknown database, не запускай миграции. Сверь запущенный проект, имя выбранной базы и права пользователя nick. При Connection refused проверь docker compose ps.

**Подсказка**

Если видишь другую базу, остановись до изменения схемы. Проверь, что используешь контейнер web из php-symfony-course.

[← Предыдущий](../14/README.md)  [Следующий →](../16/README.md)
