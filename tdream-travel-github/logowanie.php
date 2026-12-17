
<?php

session_start();

require_once "config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($email) || empty($password)) {

        $error = "Wypełnij wszystkie pola.";

    } else {

        $stmt = $pdo->prepare(
            "SELECT id, name, email, password
             FROM users
             WHERE email = ?"
        );

        $stmt->execute([$email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["user_email"] = $user["email"];

            setcookie("last_login", (string)time(), [
                "expires" => time() + (30 * 24 * 60 * 60),
                "path" => "/tdream-travel/",
                "httponly" => true,
                "samesite" => "Lax"
            ]);

            header("Location: konto.php");
            exit;

        } else {

            $error = "Nieprawidłowy e-mail lub hasło.";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/logowanie.css">
    <title>Logowanie - TDream Travel</title>
</head>

<body>

    <div class="login-container">

        <h1>Logowanie</h1>

        <?php if (!empty($error)): ?>
            <p class="error-message">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="logowanie.php">

            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Hasło:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Zaloguj się</button>

        </form>

        <p>
            Nie masz konta?
            <a href="rejestracja.php">Zarejestruj się</a>
        </p>

        <p class="home-link">
            <a href="index.php">← Powrót na stronę główną</a>
        </p>

    </div>

</body>
</html>
