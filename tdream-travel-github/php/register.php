
<?php

session_start();

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../rejestracja.php");
    exit;
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirm_password"] ?? "";

$errors = [];

if ($name === "") {
    $errors[] = "Podaj imię.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Podaj poprawny adres e-mail.";
}

if (strlen($password) < 8) {
    $errors[] = "Hasło musi mieć minimum 8 znaków.";
}

if ($password !== $confirmPassword) {
    $errors[] = "Hasła nie są identyczne.";
}

if (empty($errors)) {
    $check = $pdo->prepare(
        "SELECT id FROM users WHERE email = ?"
    );
    $check->execute([$email]);

    if ($check->fetch()) {
        $errors[] = "Ten adres e-mail jest już zarejestrowany.";
    }
}

if (!empty($errors)) {
    foreach ($errors as $error) {
        echo htmlspecialchars($error, ENT_QUOTES, "UTF-8") . "<br>";
    }
    echo '<a href="../rejestracja.php">Wróć do rejestracji</a>';
    exit;
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    "INSERT INTO users (name, email, password)
     VALUES (?, ?, ?)"
);

$stmt->execute([$name, $email, $passwordHash]);

$_SESSION["user_name"] = $name;

header("Location: ../konto.php");
exit;

?>
