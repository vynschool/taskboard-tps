<?php
declare(strict_types=1);

session_start();

$_SESSION['tasks'] ??= [];
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$error = null;
$titleInput = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $receivedToken = $_POST['_token'] ?? null;

    if (!is_string($receivedToken) || !hash_equals($_SESSION['csrf'], $receivedToken)) {
        http_response_code(403);
        exit('Jeton invalide.');
    }

    $rawTitle = $_POST['title'] ?? '';
    $titleInput = is_string($rawTitle) ? $rawTitle : '';
    $title = trim($titleInput);
    $length = mb_strlen($title, 'UTF-8');

    if ($length < 3) {
        http_response_code(422);
        $error = 'Titre trop court';
    } elseif ($length > 120) {
        http_response_code(422);
        $error = 'Titre trop long';
    } else {
        $_SESSION['tasks'][] = [
            'title' => $title,
            'done' => false,
        ];

        header('Location: /form.php', true, 303);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form - TP 4</title>
</head>
<body>
    <form action="/form.php" method="post">
        <input type="hidden" name="_token" value="<?= e($_SESSION['csrf']) ?>">
        Titre : <input type="text" name="title" placeholder="Votre titre" value="<?= e($titleInput) ?>"><br>
        <input type="submit" value="Ajouter">
    </form>

    <?php if ($error !== null): ?>
        <p style="color:red"><?= e($error) ?></p>
    <?php endif; ?>

    <h2>Tâches</h2>
    <?php if (empty($_SESSION['tasks'])): ?>
        <p>Aucune tâche.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($_SESSION['tasks'] as $task): ?>
                <li><?= e($task['title']) ?> - <?= $task['done'] ? 'Fait' : 'À faire' ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>
