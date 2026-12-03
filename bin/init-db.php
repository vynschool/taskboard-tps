<?php
declare(strict_types=1);

$pdo = require dirname(__DIR__) . '/bootstrap.php';
$sql = file_get_contents(dirname(__DIR__) . '/schema.sql');

if ($sql === false) {
    throw new RuntimeException('Impossible de lire schema.sql');
}

$pdo->exec($sql);

echo "Schéma prêt. Les tâches existantes sont conservées." . PHP_EOL;
