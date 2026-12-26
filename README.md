# PHP и Symfony с нуля

**[Скачать ZIP](https://github.com/nickmsk9/php-symfony-course/archive/refs/heads/main.zip)** · [Все уроки](LESSONS.md) · [Первое задание](app/lessons/basics/01/README.md) · [PhpStorm](PHPSTORM.md)

| Раздел | Практика |
| --- | --- |
| [PHP 8.4](app/lessons/basics/01/README.md) | 56 мини-задач. От `echo` до классов, Composer и паттернов |
| [Кинополка](app/lessons/start/01/README.md) | 44 шага. Каталог фильмов на Symfony 7.4 с поиском, формами и MySQL |
| [Портал новостей](app/lessons/01/README.md) | 40 уроков. Doctrine ORM, авторизация, роли, API и PHPUnit |

## Читать без установки

Открой [оглавление](LESSONS.md) на GitHub или распакуй ZIP и открой `index.html` в браузере.

## Запустить практику

Нужны Docker Compose, OpenSSL и терминал macOS или Linux. На Mac подойдёт OrbStack. В папке репозитория выполни

```sh
sh setup.sh
./learn 01
```

Открой [учебник](http://127.0.0.1:18122/course/). В [task.php](app/lessons/basics/01/task.php) замени `Привет` на `Кинополка`, сохрани файл и повтори `./learn 01`.

| Команда | Действие |
| --- | --- |
| `./learn 02` | Сравнить вывод второй задачи с образцом |
| `./study 01` | Проверить первый урок портала |
| `./db-password` | Получить пароль для [phpMyAdmin](http://127.0.0.1:19122/) · логин `nick` |
| `docker compose stop` | Остановить контейнеры с сохранением данных |
| `docker compose up -d` | Запустить снова |

[Сайт проекта](http://127.0.0.1:18122/shelf) · [Портал](http://127.0.0.1:18122/course/advanced.html)

Пароли создаются при установке и хранятся в локальном `.env`. Прогресс сохраняется в браузере.
