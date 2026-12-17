
<?php
require_once "check_admin.php";


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["change_status"])) {

    $tourId = (int)($_POST["tour_id"] ?? 0);
    $newStatus = $_POST["status"] ?? "";

    $allowedStatuses = ["Opublikowana", "Ukryta"];

    if ($tourId > 0 && in_array($newStatus, $allowedStatuses, true)) {

        $update = $pdo->prepare("
            UPDATE tours
            SET status = ?
            WHERE id = ?
        ");

        $update->execute([$newStatus, $tourId]);
    }

    header("Location: tours.php");
    exit;
}



$stmt = $pdo->query("
    SELECT
        tours.id,
        tours.title,
        destinations.country,
        tours.days,
        tours.price,
        tours.status
    FROM tours
    INNER JOIN destinations
    ON tours.destination_id = destinations.id
");

$tours = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zarządzanie wycieczkami</title>
    <link rel="stylesheet" href="admin.css">
</head>

<body>

<h1>Zarządzanie wycieczkami</h1>

<a href="index.php">Powrót do panelu</a>

<h2>Lista wycieczek</h2>

<input
    type="text"
    id="searchTours"
    placeholder="Szukaj wycieczki..."
>

<br><br>

<a href="add_tour.php">Dodaj nową wycieczkę</a>

<br><br>

<div class="table-container">
<table>

    <tr>
        <th>ID</th>
        <th>Nazwa wycieczki</th>
        <th>Kraj</th>
        <th>Liczba dni</th>
        <th>Cena</th>
        <th>Status</th>
        <th>Akcje</th>
    </tr>

    <?php foreach ($tours as $tour): ?>

    <tr>

        <td><?= (int)$tour["id"] ?></td>

        <td>
            <?= htmlspecialchars($tour["title"]) ?>
        </td>

        <td>
            <?= htmlspecialchars($tour["country"]) ?>
        </td>

        <td>
            <?= (int)$tour["days"] ?>
        </td>

        <td>
            <?= htmlspecialchars($tour["price"]) ?> zł
        </td>

        <td>
            <?= htmlspecialchars($tour["status"]) ?>
        </td>

        <td>
            <form method="POST">

                <input
                    type="hidden"
                    name="tour_id"
                    value="<?= (int)$tour["id"] ?>"
                >

                <select name="status">
                    <option value="Opublikowana"
                        <?= $tour["status"] === "Opublikowana" ? "selected" : "" ?>>
                        Opublikowana
                    </option>

                    <option value="Ukryta"
                        <?= $tour["status"] === "Ukryta" ? "selected" : "" ?>>
                        Ukryta
                    </option>
                </select>

                <button type="submit" name="change_status">
                    Zmień status
                </button>

            </form>

            <a href="edit_tour.php?id=<?= (int)$tour["id"] ?>">
                Edytuj
            </a>
        </td>

    </tr>

    <?php endforeach; ?>

</table>
</div>

<script>
const searchInput = document.getElementById("searchTours");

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
