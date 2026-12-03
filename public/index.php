<?php
declare(strict_types=1);

session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

use App\TaskRepository;
use App\TaskService;

$pdo = require dirname(__DIR__) . '/bootstrap.php';
$repository = new TaskRepository($pdo);
$service = new TaskService($repository);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$errors = [];
$oldTitle = '';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'POST') {
    $token = $_POST['_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf'], $token)) {
        http_response_code(403);
        exit('Jeton CSRF invalide.');
    }

    $action = $_POST['action'] ?? '';
    if (!is_string($action) || !in_array($action, ['create', 'complete'], true)) {
        http_response_code(400);
        exit('Action invalide.');
    }

    if ($action === 'create') {
        $rawTitle = $_POST['title'] ?? '';
        if (!is_string($rawTitle)) {
            http_response_code(422);
            $errors[] = 'Le titre doit être une chaîne de caractères.';
        } else {
            $oldTitle = $rawTitle;
            try {
                $service->create($rawTitle);

                header('Location: /', true, 303);
                exit;
            } catch (InvalidArgumentException $exception) {
                http_response_code(422);
                $errors[] = $exception->getMessage();
            }
        }
    }

    if ($action === 'complete') {
        $rawId = $_POST['id'] ?? '';
        $id = is_string($rawId)
            ? filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
            : false;

        if ($id === false) {
            http_response_code(400);
            exit('Identifiant de tâche invalide.');
        }

        if (!$repository->complete($id)) {
            http_response_code(404);
            exit('Tâche introuvable.');
        }

        header('Location: /', true, 303);
        exit;
    }
}

$rawStatus = $_GET['status'] ?? 'all';
if (!is_string($rawStatus)) {
    http_response_code(400);
    exit('Paramètre status invalide.');
}

try {
    $tasks = $service->list($rawStatus);
    $status = $rawStatus;
} catch (InvalidArgumentException $exception) {
    http_response_code(400);
    exit($exception->getMessage());
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TaskBoard — Filtre &amp; Service</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 680px; margin: 2rem auto; padding: 0 1rem; }
        .error { background: #fee2e2; color: #991b1b; padding: .75rem 1rem; border-radius: 6px; margin-bottom: 1rem; }
        form.create, form.filter { display: flex; gap: .5rem; margin-bottom: 1.25rem; }
        form.create input[type="text"] { flex: 1; padding: .5rem; }
        select, button { padding: .45rem .7rem; }
        ul { list-style: none; padding: 0; }
        li { display: flex; justify-content: space-between; align-items: center; padding: .5rem 0; border-bottom: 1px solid #e5e7eb; }
        .done { text-decoration: line-through; color: #6b7280; }
    </style>
</head>
<body>
    <h1>TaskBoard</h1>

    <?php if ($errors !== []): ?>
        <div class="error">
            <?php foreach ($errors as $error): ?>
                <p><?= e($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form class="create" method="post" action="/">
        <input type="hidden" name="_token" value="<?= e($_SESSION['csrf']) ?>">
        <input type="hidden" name="action" value="create">
        <input type="text" name="title" value="<?= e($oldTitle) ?>" placeholder="Nouvelle tâche (3 à 120 caractères)" required>
        <button type="submit">Ajouter</button>
    </form>

    <form class="filter" method="get" action="/">
        <label for="status">Filtre :</label>
        <select id="status" name="status">
            <option value="all" <?= $status === 'all' ? 'selected' : '' ?>>Toutes</option>
            <option value="todo" <?= $status === 'todo' ? 'selected' : '' ?>>À faire</option>
            <option value="done" <?= $status === 'done' ? 'selected' : '' ?>>Terminées</option>
        </select>
        <button type="submit">Filtrer</button>
    </form>

    <?php if ($tasks === []): ?>
        <p>Aucune tâche pour ce filtre.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($tasks as $row): ?>
                <li>
                    <span class="<?= ((int) $row['done'] === 1) ? 'done' : '' ?>">
                        <?= e((string) $row['title']) ?>
                    </span>

                    <?php if ((int) $row['done'] === 0): ?>
                        <form method="post" action="/" style="margin:0;">
                            <input type="hidden" name="_token" value="<?= e($_SESSION['csrf']) ?>">
                            <input type="hidden" name="action" value="complete">
                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                            <button type="submit">Terminer</button>
                        </form>
                    <?php else: ?>
                        <span>Terminée</span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>
