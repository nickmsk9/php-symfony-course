<?php
declare(strict_types=1);
interface Source { public function all(): array; }
// TODO: добавь DemoSource
final class Feed
{
    public function __construct(private Source $source) {}
    public function count(): int { return 0; }
}
