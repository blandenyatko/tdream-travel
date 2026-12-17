
<?php
session_start();

require_once "config/database.php";

$isAdmin = false;
$isLoggedIn = isset($_SESSION["user_id"]);

if ($isLoggedIn) {
    $stmt = $pdo->prepare("
        SELECT role
        FROM users
        WHERE id = ?
    ");

    $stmt->execute([$_SESSION["user_id"]]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        $isLoggedIn = false;
        session_unset();
        session_destroy();
    } elseif ($user["role"] === "admin") {
        $isAdmin = true;
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TDream Travel</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <div class="brand">
            <h1>TDream Travel</h1>
            <p>Odkryj świat i podróżuj razem z nami!</p>
        </div>

        <nav>
            <a href="index.php">Strona główna</a>
            <a href="galeria.html">Galeria</a>
            <a href="index.php#kontakt">Kontakt</a>

            <?php if ($isLoggedIn): ?>
                <a href="konto.php">Moje konto</a>
                <a href="wyloguj.php">Wyloguj się</a>
            <?php else: ?>
                <a href="logowanie.php">Zaloguj się</a>
                <a href="rejestracja.php">Rejestracja</a>
            <?php endif; ?>

            <?php if ($isAdmin): ?>
                <a href="admin/index.php">Panel administratora</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>
        <div class="hero">
            <h2>Witaj w TDream Travel!</h2>
            <p>Znajdź swoją wymarzoną podróż.</p>
            <p>Odkryj ciekawe miejsca i zaplanuj swoją podróż!</p>


        </div>

        <section class="destination">
            <h3>Nasze kierunki</h3>

            <div class="destination-list">

                <div class="destination">
                    <h4>Włochy</h4>
                    <p>Odkryj słoneczną Italię pełną zabytków, sztuki i wyśmienitej kuchni.</p>
                    <img src="images/wlochy-12200.jpg" alt="Włochy">
                    <a href="włochy.html">Przeglądaj oferty</a>
                </div>

                <div class="destination">
                    <h4>Hiszpania</h4>
                    <p>Odkryj gorące rytmy flamenco, słoneczne plaże i wyśmienite tapas.</p>
                    <img src="images/hiszpania.jpg" alt="Hiszpania">
                    <a href="hiszpania.html">Przeglądaj oferty</a>
                </div>

                <div class="destination">
                    <h4>Grecja</h4>
                    <p>Odkryj kolebkę starożytnej historii, malownicze wyspy i śródziemnomorską kuchnię.</p>
                    <img src="images/Grecja.jpg" alt="Grecja">
                    <a href="grecja.html">Przeglądaj oferty</a>
                </div>

            </div>
        </section>
    </main>

    <footer id="kontakt">
        <h3>Kontakt</h3>
        <p>Masz pytania? Skontaktuj się z nami!</p>
        <p>Email: blandenyatko54@gmai.com</p>
        <p>Telefon: +48 575450198</p>
        <p>&copy; 2026 TDream Travel. Wszystkie prawa zastrzeżone.</p>
    </footer>

    <script src="js/script.js"></script>

</body>
</html>
