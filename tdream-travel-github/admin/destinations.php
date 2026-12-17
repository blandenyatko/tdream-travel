
<?php
require_once "check_admin.php";
require_once "../config/database.php";

$error = "";




if (isset($_GET["delete"])) {

    $id = filter_input(INPUT_GET, "delete", FILTER_VALIDATE_INT);

    if ($id) {
        try {
            $stmt = $pdo->prepare(
                "DELETE FROM destinations WHERE id = ?"
            );
            $stmt->execute([$id]);

            header("Location: destinations.php");
            exit;

        } catch (PDOException $e) {
            $error = "Nie można usunąć kierunku, ponieważ jest powiązany z wycieczkami.";
        }
    }
}





if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $country = trim($_POST["country"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $image = trim($_POST["image"] ?? "");

    if ($country === "") {
        $error = "Podaj nazwę kraju.";

    } elseif (isset($_POST["edit"]) && $id) {

        $stmt = $pdo->prepare("
            UPDATE destinations
            SET country = ?, description = ?, image = ?
            WHERE id = ?
        ");

        $stmt->execute([$country, $description, $image, $id]);

        header("Location: destinations.php");
        exit;

    } elseif (isset($_POST["add"])) {

        $stmt = $pdo->prepare("
            INSERT INTO destinations (country, description, image)
            VALUES (?, ?, ?)
        ");

        $stmt->execute([$country, $description, $image]);

        header("Location: destinations.php");
        exit;
    }
}




$editDestination = null;

if (isset($_GET["edit"])) {

    $id = filter_input(INPUT_GET, "edit", FILTER_VALIDATE_INT);

    if ($id) {
        $stmt = $pdo->prepare(
            "SELECT * FROM destinations WHERE id = ?"
        );
        $stmt->execute([$id]);

        $editDestination = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}




$stmt = $pdo->query("
    SELECT * FROM destinations
    ORDER BY id ASC
");

$destinations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zarządzanie kierunkami</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

    <h1>Zarządzanie kierunkami podróży</h1>

    <a href="index.php">Powrót do panelu</a>

    <?php if ($error !== ""): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <h2>
        <?= $editDestination ? "Edytuj kierunek" : "Dodaj nowy kierunek" ?>
    </h2>

    <form method="POST">

        <?php if ($editDestination): ?>
            <input type="hidden" name="id"
                   value="<?= (int)$editDestination["id"] ?>">
        <?php endif; ?>

        <label>Kraj:</label><br>
        <input type="text" name="country"
               value="<?= htmlspecialchars($editDestination["country"] ?? "") ?>"
               required>
        <br><br>

        <label>Opis:</label><br>
        <textarea name="description"><?= htmlspecialchars($editDestination["description"] ?? "") ?></textarea>
        <br><br>

        <label>Zdjęcie (ścieżka):</label><br>
        <input type="text" name="image"
               value="<?= htmlspecialchars($editDestination["image"] ?? "") ?>">
        <br><br>

        <?php if ($editDestination): ?>
            <button type="submit" name="edit">Zapisz zmiany</button>
            <a href="destinations.php">Anuluj</a>
        <?php else: ?>
            <button type="submit" name="add">Dodaj kierunek</button>
        <?php endif; ?>

    </form>

    <h2>Lista kierunków</h2>

    <input
        type="text"
        id="searchDestinations"
        placeholder="Szukaj kierunku..."
    >

    <br><br>

    <div class="table-container">
<table>
        <tr>
            <th>ID</th>
            <th>Kraj</th>
            <th>Opis</th>
            <th>Zdjęcie</th>
            <th>Akcje</th>
        </tr>

        <?php foreach ($destinations as $destination): ?>
        <tr>
            <td><?= (int)$destination["id"] ?></td>
            <td><?= htmlspecialchars($destination["country"]) ?></td>
            <td><?= htmlspecialchars($destination["description"] ?? "") ?></td>
            <td><?= htmlspecialchars($destination["image"] ?? "") ?></td>
            <td>
                <a href="destinations.php?edit=<?= (int)$destination["id"] ?>">
                    Edytuj
                </a>

                |

                <a href="destinations.php?delete=<?= (int)$destination["id"] ?>"
                   onclick="return confirm('Czy na pewno chcesz usunąć ten kierunek?');">
                    Usuń
                </a>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>
<div>
    <script>
    const searchInput = document.getElementById("searchDestinations");

    searchInput.addEventListener("input", function() {

        const searchText = searchInput.value.toLowerCase();
        const rows = document.querySelectorAll("table tr");

        rows.forEach(function(row, index) {

            if (index === 0) return;

            const rowText = row.textContent.toLowerCase();

            row.style.display = rowText.includes(searchText)
                ? ""
                : "none";
        });
    });
    </script>

</body>
</html>
