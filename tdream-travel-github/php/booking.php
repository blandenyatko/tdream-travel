
<?php
session_start();
require_once "../config/database.php";



if (!isset($_SESSION["user_id"])) {
    header("Location: ../logowanie.php");
    exit;
}



if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../rezerwacja.php");
    exit;
}



$tourId = filter_input(INPUT_POST, "tour_id", FILTER_VALIDATE_INT);
$people = filter_input(INPUT_POST, "people", FILTER_VALIDATE_INT);



if ($tourId === false || $tourId === null || $tourId < 1) {
    exit("Wybierz prawidłową wycieczkę.");
}



if ($people === false || $people === null || $people < 1 || $people > 20) {
    exit("Nieprawidłowa liczba osób.");
}



$stmt = $pdo->prepare("
    SELECT
        tours.id,
        tours.title,
        tours.days,
        tours.price,
        destinations.country
    FROM tours
    INNER JOIN destinations
        ON tours.destination_id = destinations.id
    WHERE tours.id = ?
      AND tours.status = 'Opublikowana'
");

$stmt->execute([$tourId]);
$tour = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tour) {
    exit("Wybrana wycieczka nie jest dostępna.");
}


$price = (float)$tour["price"];
$days = (int)$tour["days"];
$total = $price * $people;


$stmt = $pdo->prepare("
    INSERT INTO reservations (user_id, tour_id, people, status)
    VALUES (?, ?, ?, 'Oczekuje')
");

$stmt->execute([
    $_SESSION["user_id"],
    $tourId,
    $people
]);

$bookingId = $pdo->lastInsertId();

?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rezerwacja przyjęta - TDream Travel</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px 15px;
            color: #263445;
        }

        .booking-result {
            max-width: 550px;
            margin: 30px auto;
            padding: 25px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }

        h1 {
            color: #1769aa;
        }

        .success {
            color: #16803c;
            font-weight: bold;
        }

        .total {
            font-size: 20px;
            font-weight: bold;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            color: #1769aa;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="booking-result">

    <h1>TDream Travel</h1>

    <p class="success">
        Twoja rezerwacja została zapisana!
    </p>

    <p>
        Numer rezerwacji:
        <strong><?= (int)$bookingId ?></strong>
    </p>

    <p>
        Imię i nazwisko:
        <?= htmlspecialchars($_SESSION["user_name"] ?? "Użytkownik") ?>
    </p>

    <p>
        Wycieczka:
        <?= htmlspecialchars($tour["title"]) ?>
    </p>

    <p>
        Kierunek:
        <?= htmlspecialchars($tour["country"]) ?>
    </p>

    <p>Liczba dni: <?= $days ?></p>

    <p>Liczba osób: <?= $people ?></p>

    <p>Cena za osobę: <?= number_format($price, 2, ",", " ") ?> zł</p>

    <p class="total">
        Całkowity koszt:
        <?= number_format($total, 2, ",", " ") ?> zł
    </p>

    <p>Status rezerwacji: Oczekuje</p>

    <a href="../index.php">Powrót na stronę główną</a>

</div>

</body>
</html>
