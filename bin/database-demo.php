<?php
declare(strict_types=1);

use App\Task;
use App\TaskRepository;

$pdo = require dirname(__DIR__) . '/bootstrap.php';
$repository = new TaskRepository($pdo);

$id = $repository->add(new Task("L'étude de PDO"));
$repository->complete($id);

print_r($repository->all());
