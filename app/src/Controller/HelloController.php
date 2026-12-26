<?php
declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HelloController
{
    #[Route('/', name: 'home')]
    #[Route('/hello/{name}', name: 'hello')]
    public function hello(string $name = 'Никита'): Response
    {
        $safeName = htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        return new Response(<<<HTML
        <!doctype html><html lang="ru"><meta charset="utf-8"><title>Symfony · Первый маршрут</title>
        <style>body{font:20px/1.6 system-ui;max-width:680px;margin:12vh auto;padding:24px;color:#21344a}small,a{color:#6843ba}code{background:#f1eefb;padding:3px 6px}</style>
        <p><a href="/course/">Курс с нуля · основы PHP и Кинополка →</a></p><small>Symfony · Урок 1</small><h1>Привет, $safeName!</h1>
        <p>Откройте <a href="/hello/Anna">/hello/Anna</a>. Symfony подставит имя из адреса в аргумент метода <code>hello()</code>. Метод вернёт страницу в объекте <code>Response</code>.</p>
        <h2>Попробуйте сами</h2><p>Замените Anna в адресе своим именем. Затем откройте <code>src/Controller/HelloController.php</code> и измените приветствие.</p></html>
        HTML);
    }
}
