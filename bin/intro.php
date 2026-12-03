<?php
declare(strict_types=1);
// Variables scalaires : string pour le nom, int pour les compteurs.
$name = 'Nora';
$total = 5;       // Jamais négatif en jeu de données " valide ".
$completed = 3;   // Peut être égal à $total (tout fini) ou supérieur (incohérence).
// Calculer le nombre restant et afficher le bilan.
// Penser garde-fous AVANT echo : un message métier ne doit pas masquer une erreur de données.
$bilan = $total - $completed;

if($bilan === 0){
    echo "Tout est terminé", PHP_EOL;
}
else if($bilan > 0){
    echo "Travail en cours", PHP_EOL;
    echo $name . " : " . $bilan . " tâches en cours sur " . $total . " à faire.", PHP_EOL;
}

