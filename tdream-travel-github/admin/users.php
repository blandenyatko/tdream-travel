
<?php
require_once "check_admin.php";


$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userId = (int)($_POST["user_id"] ?? 0);
    $newPassword = $_POST["new_password"] ?? "";

    if (strlen($newPassword) < 8) {
        $error = "Hasło musi mieć minimum 8 znaków.";
    } else {
        

        $stmt = $pdo->prepare("
            UPDATE users
            SET password = ?
            WHERE id = ? AND role = 'user'
        ");

        $passwordHash = password_hash(
            $newPassword,
            PASSWORD_DEFAULT
        );

        $stmt->execute([$passwordHash, $userId]);

        if ($stmt->rowCount() > 0) {
            $message = "Hasło zostało zmienione.";
        } else {
            $error = "Nie znaleziono użytkownika lub nie można zmienić jego hasła.";
        }
    }
}



$stmt = $pdo->query("
    SELECT id, name, email, created_at
    FROM users
    WHERE role = 'user'
    ORDER BY id DESC
");

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Użytkownicy</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<h1>Użytkownicy</h1>

<a href="index.php">← Powrót do panelu administratora</a>

<?php if ($message): ?>
    <p style="color: green;">
        <?= htmlspecialchars($message) ?>
    </p>
<?php endif; ?>

<?php if ($error): ?>
    <p style="color: red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<h2>Lista użytkowników</h2>

<div class="table-container">
<table>
    <tr>
        <th>ID</th>
        <th>Imię</th>
        <th>E-mail</th>
        <th>Data rejestracji</th>
        <th>Zmiana hasła</th>
    </tr>

    <?php foreach ($users as $user): ?>
    <tr>
        <td><?= (int)$user["id"] ?></td>

        <td>
            <?= htmlspecialchars($user["name"]) ?>
        </td>

        <td>
            <?= htmlspecialchars($user["email"]) ?>
        </td>

        <td>
            <?= htmlspecialchars($user["created_at"]) ?>
        </td>

        <td>
            <form method="POST">
                <input
                    type="hidden"
                    name="user_id"
                    value="<?= (int)$user["id"] ?>"
                >

                <input
                    type="password"
                    name="new_password"
                    placeholder="Nowe hasło"
                    minlength="8"
                    required
                >

                <button type="submit">
                    Zmień hasło
                </button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>

    <?php if (empty($users)): ?>
    <tr>
        <td colspan="5">Brak zwykłych użytkowników.</td>
    </tr>
    <?php endif; ?>
</table>
</div>

</body>
</html>
