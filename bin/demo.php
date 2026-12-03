<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Task;

$task = new Task('  Apprendre PDO  ');
var_dump($task->getTitle());
var_dump($task->isDone());

try {
    $task->rename('x');
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}

$task->rename('Lire SQL');
$task->complete();

var_dump($task->getTitle());
var_dump($task->isDone());
