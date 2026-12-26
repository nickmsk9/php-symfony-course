<?php
namespace App\Tests;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
final class HelloTest extends WebTestCase
{
    public function testNameInGreeting(): void
    {
        $client = static::createClient();
        $client->request('GET', '/hello/Anna');
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Anna');
    }
}
