
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../logowanie.php");
    exit;
}

require_once "../config/database.php";

$stmt = $pdo->prepare("
    SELECT role
    FROM users
    WHERE id = ?
");

$stmt->execute([$_SESSION["user_id"]]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || $user["role"] !== "admin") {
    http_response_code(403);
    die("Nie masz uprawnień do tej strony.");
}
?>
