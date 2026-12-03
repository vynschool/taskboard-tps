<?php
declare(strict_types=1);

namespace App;

use InvalidArgumentException;

final class Task
{
    private string $title;
    private bool $done = false;

    public function __construct(string $title)
    {
        $this->rename($title);
    }

    public function rename(string $title): void
    {
        $normalized = trim($title);
        $length = mb_strlen($normalized, 'UTF-8');

        if ($length < 3 || $length > 120) {
            throw new InvalidArgumentException('Titre : 3 à 120 caractères UTF-8.');
        }

        $this->title = $normalized;
    }

    public function complete(): void
    {
        $this->done = true;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function isDone(): bool
    {
        return $this->done;
    }
}
