<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
</head>
<body>
    <form action="" method="post">
        Titre : <input type="text" name="title" placeholder="Votre titre"><br>
        <input type="submit">
    </form>

    <?php
    $title = trim($_POST["title"] ?? '');
    $accepted = false;

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $length = mb_strlen($title, 'UTF-8');

        echo "Titre choisi : " . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Longueur du titre : " . $length . "<br>";

        if ($length > 120) {
            echo "<p style='color:red'>Titre trop long</p>";
        } elseif ($length < 3) {
            echo "<p style='color:red'>Titre trop court</p>";
        } else {
            echo "<p style='color:green'>Titre parfait</p>";
            $accepted = true;
        }
    }
    ?>
</body>
</html>
