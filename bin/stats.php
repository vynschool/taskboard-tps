<?php
declare(strict_types=1);

$tasks = [
    // Chaque élément : tableau associatif (clés string, pas index numérique seul).
    ['title' => 'Installer PHP', 'done' => true],
    ['title' => 'Comprendre les tableaux', 'done' => false],
    ['title' => 'Écrire une fonction', 'done' => false],
];
// La clé 'done' doit rester un booléen strict ; éviter 0/1 ici pour ne pas brouiller ===.

$finished = 0;
$unfinished = 0;

for ($i=0; $i < 3; $i++) {
    if($tasks[$i]['done'] === true){
        echo "[x] • " . $tasks[$i]['title'], PHP_EOL;
        $finished++;
    }
    else {
        echo "[ ] • " . $tasks[$i]['title'], PHP_EOL;
        $unfinished++;
    }
}

$total = count($tasks);
$progression = round(100 * $finished / $total, 1);
echo "Total : " . $total, PHP_EOL;
echo "Terminées : " . $finished, PHP_EOL;
echo "À faire : " . $unfinished, PHP_EOL;
echo "Progression : " . $progression . "%", PHP_EOL;