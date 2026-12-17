
<?php
require_once "check_admin.php";
require_once "../config/database.php";

$error = "";



if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete"])) {

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    if ($id) {
        $stmt = $pdo->prepare(
            "DELETE FROM reservations WHERE id = ?"
        );

        $stmt->execute([$id]);

        header("Location: reservations.php");
        exit;
    }

    $error = "Nieprawidłowe ID rezerwacji.";
}



if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["change_status"])) {

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $status = $_POST["status"] ?? "";

    $allowedStatuses = [
        "Oczekuje",
        "Zatwierdzona",
        "Anulowana"
    ];

    if ($id && in_array($status, $allowedStatuses, true)) {

        $stmt = $pdo->prepare("
            UPDATE reservations
            SET status = ?
            WHERE id = ?
        ");

        $stmt->execute([$status, $id]);

        header("Location: reservations.php");
        exit;

    } else {
        $error = "Nieprawidłowe dane.";
    }
}



$stmt = $pdo->query("
    SELECT
        reservations.id,
        users.name AS user_name,
        users.email,
        tours.title AS tour_title,
        reservations.people,
        reservations.booking_date,
        reservations.status
    FROM reservations
    INNER JOIN users
        ON reservations.user_id = users.id
    INNER JOIN tours
        ON reservations.tour_id = tours.id
    ORDER BY reservations.booking_date DESC
");

$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
$totalReservations = count($reservations);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zarządzanie rezerwacjami</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

    <h1>Zarządzanie rezerwacjami</h1>

    <a href="index.php">Powrót do panelu</a>

    <?php if ($error !== ""): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <h2>Lista rezerwacji (<?= $totalReservations ?>)</h2>

    <input
        type="text"
        id="searchInput"
        placeholder="Szukaj klienta lub wycieczki..."
    >

    <select id="statusFilter">
        <option value="">Wszystkie statusy</option>
        <option value="Oczekuje">Oczekuje</option>
        <option value="Zatwierdzona">Zatwierdzona</option>
        <option value="Anulowana">Anulowana</option>
    </select>

    <br><br>

    <div class="table-container">
<table>
        <tr>
            <th>ID</th>
            <th>Klient</th>
            <th>E-mail</th>
            <th>Wycieczka</th>
            <th>Liczba osób</th>
            <th>Data rezerwacji</th>
            <th>Status</th>
            <th>Akcje</th>
        </tr>

        <?php foreach ($reservations as $reservation): ?>
        <tr>
            <td><?= (int)$reservation["id"] ?></td>

            <td><?= htmlspecialchars($reservation["user_name"]) ?></td>

            <td><?= htmlspecialchars($reservation["email"]) ?></td>

            <td><?= htmlspecialchars($reservation["tour_title"]) ?></td>

            <td><?= (int)$reservation["people"] ?></td>

            <td><?= htmlspecialchars($reservation["booking_date"]) ?></td>

            <td><?= htmlspecialchars($reservation["status"]) ?></td>

            <td>
                <form method="POST">
                    <input type="hidden" name="id"
                           value="<?= (int)$reservation["id"] ?>">

                    <select name="status">
                        <option value="Oczekuje"
                            <?= $reservation["status"] === "Oczekuje" ? "selected" : "" ?>>
                            Oczekuje
                        </option>

                        <option value="Zatwierdzona"
                            <?= $reservation["status"] === "Zatwierdzona" ? "selected" : "" ?>>
                            Zatwierdzona
                        </option>

                        <option value="Anulowana"
                            <?= $reservation["status"] === "Anulowana" ? "selected" : "" ?>>
                            Anulowana
                        </option>
                    </select>

                    <button type="submit" name="change_status">
                        Zmień status
                    </button>
                </form>

                <br>

                <form method="POST"
                      onsubmit="return confirm('Czy na pewno chcesz usunąć tę rezerwację?');">

                    <input type="hidden" name="id"
                           value="<?= (int)$reservation["id"] ?>">

                    <button type="submit" name="delete">
                        Usuń
                    </button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>
<div>
    <script>
    const searchInput = document.getElementById("searchInput");
    const statusFilter = document.getElementById("statusFilter");

    function filterReservations() {

        const searchText = searchInput.value.toLowerCase();
        const selectedStatus = statusFilter.value;

        const rows = document.querySelectorAll("table tr");

        rows.forEach(function(row, index) {

            if (index === 0) return;

            const rowText = row.textContent.toLowerCase();
            const rowStatus = row.cells[6].textContent.trim();

            const matchesSearch = rowText.includes(searchText);

            const matchesStatus =
                selectedStatus === "" || rowStatus === selectedStatus;

            row.style.display =
                matchesSearch && matchesStatus ? "" : "none";
        });
    }

    searchInput.addEventListener("input", filterReservations);
    statusFilter.addEventListener("change", filterReservations);
    </script>

</body>
</html>
