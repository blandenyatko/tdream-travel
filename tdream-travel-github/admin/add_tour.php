
<?php
require_once "check_admin.php";
require_once "../config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $destinationId = (int)($_POST["destination_id"] ?? 0);
    $days = (int)($_POST["days"] ?? 0);
    $price = (float)($_POST["price"] ?? 0);
    $description = trim($_POST["description"] ?? "");

    if ($title === "" || $destinationId <= 0 || $days <= 0 || $price <= 0) {
        $error = "Wypełnij poprawnie wszystkie wymagane pola.";
    } else {

        $stmt = $pdo->prepare("
            INSERT INTO tours
            (destination_id, title, days, price, description)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $destinationId,
            $title,
            $days,
            $price,
            $description
        ]);

        header("Location: tours.php");
        exit;
    }
}

$destinations = $pdo->query(
    "SELECT id, country FROM destinations"
)->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Dodaj wycieczkę</title>
</head>

<body>

<h1>Dodaj nową wycieczkę</h1>

<a href="tours.php">Powrót do listy wycieczek</a>

<?php if ($error !== ""): ?>
    <p style="color: red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<form method="POST">

    <label>Nazwa wycieczki:</label><br>
    <input type="text" name="title" required><br><br>

    <label>Kierunek podróży:</label><br>

    <select name="destination_id" required>
        <option value="">Wybierz kraj</option>

        <?php foreach ($destinations as $destination): ?>
            <option value="<?= (int)$destination["id"] ?>">
                <?= htmlspecialchars($destination["country"]) ?>
            </option>
        <?php endforeach; ?>

    </select><br><br>

    <label>Liczba dni:</label><br>
    <input type="number" name="days" min="1" required><br><br>

    <label>Cena (zł):</label><br>
    <input type="number" name="price" min="0.01" step="0.01" required><br><br>

    <label>Opis wycieczki:</label><br>
    <textarea name="description"></textarea><br><br>

    <button type="submit">Dodaj wycieczkę</button>

</form>

</body>
</html>
