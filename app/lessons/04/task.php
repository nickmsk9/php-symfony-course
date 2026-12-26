<?php
declare(strict_types=1);
final class Article
{
    public function __construct(private string $title) {}
    public function title(): string { return ''; }
    public function publish(): void {}
    public function isPublished(): bool { return false; }
}
