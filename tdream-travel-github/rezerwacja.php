
<?php
session_start();
require_once "config/database.php";

$isLoggedIn = isset($_SESSION["user_id"]);

$stmt = $pdo->query("
    SELECT
        tours.id,
        tours.title,
        tours.days,
        tours.price,
        destinations.country
    FROM tours
    INNER JOIN destinations
        ON tours.destination_id = destinations.id
    WHERE tours.status = 'Opublikowana'
    ORDER BY tours.id
");

$tours = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rezerwacja - TDream Travel</title>
    <link rel="stylesheet" href="css/rezerwacja.css">
</head>
<body>

<header>
    <h1>TDream Travel</h1>
    <p>Twoja podróż zaczyna się tutaj!</p>
</header>

<main>
    <div class="booking-card">
        <h2>Zarezerwuj swoją podróż</h2>

        <?php if (!$isLoggedIn): ?>

            <p>Aby zarezerwować wycieczkę, musisz zalogować się na swoje konto.</p>
            <a href="logowanie.php">Zaloguj się</a>
            <p>Nie masz jeszcze konta?</p>
            <a href="rejestracja.php">Zarejestruj się</a>

        <?php elseif (empty($tours)): ?>

            <p>Obecnie nie ma dostępnych wycieczek.</p>

        <?php else: ?>

            <p class="subtitle">
                Zalogowano jako:
                <?= htmlspecialchars($_SESSION["user_name"] ?? "Użytkownik") ?>
            </p>

            <form action="php/booking.php" method="POST">

                <label for="tour_id">Wybierz wycieczkę:</label>

                <select name="tour_id" id="tour_id" required>
                    <option value="">-- Wybierz wycieczkę --</option>

                    <?php foreach ($tours as $tour): ?>
                        <option
                            value="<?= (int)$tour["id"] ?>"
                            data-price="<?= htmlspecialchars($tour["price"]) ?>"
                            data-days="<?= (int)$tour["days"] ?>"
                        >
                            <?= htmlspecialchars($tour["title"]) ?>
                            - <?= htmlspecialchars($tour["country"]) ?>
                            (<?= (int)$tour["days"] ?> dni,
                            <?= htmlspecialchars($tour["price"]) ?> zł/os.)
                        </option>
                    <?php endforeach; ?>

                </select>

                <label for="people">Liczba osób:</label>

                <input
                    type="number"
                    name="people"
                    id="people"
                    min="1"
                    max="20"
                    value="1"
                    required
                >

                <div id="price-preview">
                    <p>Cena za osobę: <span id="price">-</span></p>
                    <p>Liczba dni: <span id="days">-</span></p>
                    <p>
                        <strong>
                            Całkowity koszt: <span id="total">-</span>
                        </strong>
                    </p>
                </div>

                <button type="submit">Zarezerwuj wycieczkę</button>

            </form>

        <?php endif; ?>

        <a href="index.php" class="back-link">
            ← Powrót na stronę główną
        </a>
    </div>
</main>

<footer>
    <p>© 2026 TDream Travel. Wszystkie prawa zastrzeżone.</p>
</footer>

<script>
const tourSelect = document.getElementById("tour_id");
const peopleInput = document.getElementById("people");

const priceElement = document.getElementById("price");
const daysElement = document.getElementById("days");
const totalElement = document.getElementById("total");

function calculateTotal() {
    const selectedOption = tourSelect.options[tourSelect.selectedIndex];

    if (!selectedOption || !selectedOption.value) {
        priceElement.textContent = "-";
        daysElement.textContent = "-";
        totalElement.textContent = "-";
        return;
    }

    const price = Number(selectedOption.dataset.price);
    const days = Number(selectedOption.dataset.days);
    const people = Number(peopleInput.value);

    priceElement.textContent = price.toFixed(2) + " zł";
    daysElement.textContent = days;

    if (!Number.isInteger(people) || people < 1 || people > 20) {
        totalElement.textContent = "-";
        return;
    }

    totalElement.textContent = (price * people).toFixed(2) + " zł";
}

if (tourSelect && peopleInput) {
    tourSelect.addEventListener("change", calculateTotal);
    peopleInput.addEventListener("input", calculateTotal);
}
</script>

</body>
</html>
