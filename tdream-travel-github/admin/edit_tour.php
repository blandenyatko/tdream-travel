
<?php
require_once "check_admin.php";
require_once "../config/database.php";

$id = (int)($_GET["id"] ?? 0);

if ($id <= 0) {
    die("Nieprawidłowy identyfikator wycieczki.");
}

$stmt = $pdo->prepare("SELECT * FROM tours WHERE id = ?");
$stmt->execute([$id]);

$tour = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tour) {
    die("Nie znaleziono wycieczki.");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Usuwanie wycieczki
    if (isset($_POST["delete"])) {

        try {
            $delete = $pdo->prepare(
                "DELETE FROM tours WHERE id = ?"
            );

            $delete->execute([$id]);

            header("Location: tours.php");
            exit;

        } catch (PDOException $e) {
            $error = "Nie można usunąć wycieczki. Może posiadać rezerwacje.";
        }

    } else {

        // Edytowanie wycieczki
        $title = trim($_POST["title"] ?? "");
        $destinationId = (int)($_POST["destination_id"] ?? 0);
        $days = (int)($_POST["days"] ?? 0);
        $price = (float)($_POST["price"] ?? 0);
        $description = trim($_POST["description"] ?? "");

        if ($title === "" || $destinationId <= 0 || $days <= 0 || $price <= 0) {

            $error = "Wypełnij poprawnie wszystkie wymagane pola.";

        } else {

            $update = $pdo->prepare("
                UPDATE tours
                SET destination_id = ?,
                    title = ?,
                    days = ?,
                    price = ?,
                    description = ?
                WHERE id = ?
            ");

            $update->execute([
                $destinationId,
                $title,
                $days,
                $price,
                $description,
                $id
            ]);

            header("Location: tours.php");
            exit;
        }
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edytuj wycieczkę</title>
</head>

<body>

<h1>Edytuj wycieczkę</h1>

<a href="tours.php">Powrót do listy</a>

<?php if ($error !== ""): ?>
    <p style="color: red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<form method="POST">

    <label>Nazwa wycieczki:</label><br>

    <input
        type="text"
        name="title"
        value="<?= htmlspecialchars($tour["title"]) ?>"
        required
    >

    <br><br>

    <label>Kierunek podróży:</label><br>

    <select name="destination_id" required>

        <?php foreach ($destinations as $destination): ?>

            <option
                value="<?= (int)$destination["id"] ?>"
                <?= (int)$destination["id"] === (int)$tour["destination_id"] ? "selected" : "" ?>
            >
                <?= htmlspecialchars($destination["country"]) ?>
            </option>

        <?php endforeach; ?>

    </select>

    <br><br>

    <label>Liczba dni:</label><br>

    <input
        type="number"
        name="days"
        value="<?= (int)$tour["days"] ?>"
        min="1"
        required
    >

    <br><br>

    <label>Cena (zł):</label><br>

    <input
        type="number"
        name="price"
        value="<?= htmlspecialchars($tour["price"]) ?>"
        min="0.01"
        step="0.01"
        required
    >

    <br><br>

    <label>Opis:</label><br>

    <textarea name="description"><?= htmlspecialchars($tour["description"] ?? "") ?></textarea>

    <br><br>

    <button type="submit">Zapisz zmiany</button>

</form>

<hr>

<form method="POST"
      onsubmit="return confirm('Czy na pewno chcesz usunąć tę wycieczkę?');">

    <button type="submit" name="delete" value="1">
        Usuń wycieczkę
    </button>

</form>

</body>
</html>