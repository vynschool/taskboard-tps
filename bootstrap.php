<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

if (!is_dir(__DIR__ . '/var')) {
    mkdir(__DIR__ . '/var', 0775, true);
}

return new PDO('sqlite:' . __DIR__ . '/var/tasks.sqlite', null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
