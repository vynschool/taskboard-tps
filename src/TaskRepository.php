<?php
declare(strict_types=1);

namespace App;

use PDO;

final class TaskRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function all(): array
    {
        return $this->matching(null);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function matching(?bool $done): array
    {
        if ($done === null) {
            $stmt = $this->pdo->query('SELECT id, title, done, created_at FROM task ORDER BY id DESC');

            return $stmt->fetchAll();
        }

        $stmt = $this->pdo->prepare(
            'SELECT id, title, done, created_at FROM task WHERE done = :done ORDER BY id DESC'
        );
        $stmt->execute([
            'done' => $done ? 1 : 0,
        ]);

        return $stmt->fetchAll();
    }

    public function add(Task $task): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO task (title, done) VALUES (:title, :done)'
        );
        $stmt->execute([
            'title' => $task->getTitle(),
            'done' => $task->isDone() ? 1 : 0,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function complete(int $id): bool
    {
        $check = $this->pdo->prepare('SELECT id FROM task WHERE id = :id');
        $check->execute(['id' => $id]);

        if ($check->fetch() === false) {
            return false;
        }

        $stmt = $this->pdo->prepare('UPDATE task SET done = 1 WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return true;
    }
}
