
<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: logowanie.php");
    exit;
}

require_once "config/database.php";

$message = "";
$error = "";


if (empty($_SESSION["password_token"])) {
    $_SESSION["password_token"] = bin2hex(random_bytes(32));
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $currentPassword = $_POST["current_password"] ?? "";
    $newPassword = $_POST["new_password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";
    $token = $_POST["password_token"] ?? "";

    if (!hash_equals($_SESSION["password_token"], $token)) {
        $error = "Nieprawidłowe żądanie.";
    } elseif (
        $currentPassword === "" ||
        $newPassword === "" ||
        $confirmPassword === ""
    ) {
        $error = "Wypełnij wszystkie pola.";
    } else {


        $stmt = $pdo->prepare("
            SELECT password
            FROM users
            WHERE id = ?
        ");

        $stmt->execute([$_SESSION["user_id"]]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($currentPassword, $user["password"])) {
            $error = "Aktualne hasło jest nieprawidłowe.";
        } elseif (strlen($newPassword) < 8) {
            $error = "Nowe hasło musi mieć minimum 8 znaków.";
        } elseif ($newPassword !== $confirmPassword) {
            $error = "Nowe hasła nie są identyczne.";
        } elseif ($newPassword === $currentPassword) {
            $error = "Nowe hasło musi być inne niż aktualne.";
        } else {


            $passwordHash = password_hash(
                $newPassword,
                PASSWORD_DEFAULT
            );


            $update = $pdo->prepare("
                UPDATE users
                SET password = ?
                WHERE id = ?
            ");

            $update->execute([
                $passwordHash,
                $_SESSION["user_id"]
            ]);

            session_regenerate_id(true);

            $_SESSION["password_token"] = bin2hex(random_bytes(32));

            $message = "Hasło zostało pomyślnie zmienione!";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Moje konto - TDream Travel</title>

    <link rel="stylesheet" href="css/konto.css">

    <style>
        .password-section {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }

        .password-section input {
            display: block;
            width: 100%;
            padding: 11px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        .password-section button {
            padding: 11px 18px;
            background-color: #1769aa;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .password-section button:hover {
            background-color: #0e4f85;
        }

        .success-message {
            color: green;
            margin: 12px 0;
        }

        .error-message {
            color: red;
            margin: 12px 0;
        }
    </style>
</head>

<body>

<header>
    <h1>TDream Travel</h1>
    <p>Twoje konto</p>
</header>

<main>

    <div class="account-card">

        <h2>
            Witaj, <?= htmlspecialchars($_SESSION["user_name"]) ?>!
        </h2>

        <p class="welcome-message">
            Cieszymy się, że jesteś z nami!
        </p>

        <div class="account-info">

            <h3>Informacje o koncie</h3>

            <p>
                <strong>Imię:</strong>
                <?= htmlspecialchars($_SESSION["user_name"]) ?>
            </p>

            <p>
                <strong>E-mail:</strong>
                <?= htmlspecialchars($_SESSION["user_email"]) ?>
            </p>

            <?php if (isset($_COOKIE["last_login"])): ?>

                <p>
                    <strong>Ostatnie logowanie:</strong>
                    <?= date("d.m.Y H:i", (int)$_COOKIE["last_login"]) ?>
                </p>

            <?php endif; ?>

        </div>

        <div class="password-section">

            <h3>Zmiana hasła</h3>

            <?php if ($message): ?>
                <p class="success-message">
                    <?= htmlspecialchars($message) ?>
                </p>
            <?php endif; ?>

            <?php if ($error): ?>
                <p class="error-message">
                    <?= htmlspecialchars($error) ?>
                </p>
            <?php endif; ?>

            <form method="POST">

                <input
                    type="hidden"
                    name="password_token"
                    value="<?= htmlspecialchars($_SESSION["password_token"]) ?>"
                >

                <input
                    type="password"
                    name="current_password"
                    placeholder="Aktualne hasło"
                    required
                >

                <input
                    type="password"
                    name="new_password"
                    placeholder="Nowe hasło (minimum 8 znaków)"
                    minlength="8"
                    required
                >

                <input
                    type="password"
                    name="confirm_password"
                    placeholder="Powtórz nowe hasło"
                    minlength="8"
                    required
                >

                <button type="submit">
                    Zmień hasło
                </button>

            </form>

        </div>

        <div class="account-links">

            <a href="index.php">Strona główna</a>

            <a href="rezerwacja.php">Zarezerwuj wycieczkę</a>

            <a href="wyloguj.php" class="logout-button">
                Wyloguj się
            </a>

        </div>

    </div>

</main>

<footer>
    <p>© 2026 TDream Travel. Wszystkie prawa zastrzeżone.</p>
</footer>

</body>
</html>
