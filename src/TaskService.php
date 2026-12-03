<?php
declare(strict_types=1);

namespace App;

use InvalidArgumentException;

final class TaskService
{
    public function __construct(private readonly TaskRepository $repository)
    {
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function list(string $status): array
    {
        $done = match ($status) {
            'all' => null,
            'todo' => false,
            'done' => true,
            default => throw new InvalidArgumentException('Filtre inconnu.'),
        };

        return $this->repository->matching($done);
    }

    public function create(string $title): int
    {
        return $this->repository->add(new Task($title));
    }
}
