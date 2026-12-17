
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rejestracja - TDream Travel</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #eef5fa;
            color: #333;
        }

        header {
            background: #176b9b;
            color: white;
            text-align: center;
            padding: 30px;
        }

        main {
            display: flex;
            justify-content: center;
            padding: 50px 20px;
        }

        .register-card {
            background: white;
            width: 100%;
            max-width: 450px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        h2 {
            color: #176b9b;
            text-align: center;
            margin-bottom: 25px;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: bold;
            margin: 12px 0 8px;
        }

        input {
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 16px;
        }

        input:focus {
            outline: none;
            border-color: #176b9b;
        }

        button {
            margin-top: 25px;
            padding: 14px;
            background: #176b9b;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #105477;
        }

        .login-link,
        .home-link {
            text-align: center;
            margin-top: 20px;
        }

        .login-link a,
        .home-link a {
            color: #176b9b;
            text-decoration: none;
        }

        .login-link a:hover,
        .home-link a:hover {
            text-decoration: underline;
        }

        .message {
            text-align: center;
            margin-bottom: 15px;
            color: #c0392b;
        }

        .success {
            color: #16803c;
        }
    </style>
</head>

<body>

<header>
    <h1>TDream Travel</h1>
    <p>Twoja podróż zaczyna się tutaj!</p>
</header>

<main>
    <div class="register-card">

        <h2>Utwórz konto</h2>

        <?php if (!empty($errors)): ?>
            <?php foreach ($errors as $error): ?>
                <p class="message">
                    <?= htmlspecialchars($error) ?>
                </p>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <p class="message success">
                <?= htmlspecialchars($success) ?>
            </p>
        <?php endif; ?>

        <form action="php/register.php" method="POST">

            <label for="name">Imię:</label>
            <input type="text" name="name" id="name"
                   placeholder="Twoje imię" required>

            <label for="email">E-mail:</label>
            <input type="email" name="email" id="email"
                   placeholder="example@email.com" required>

            <label for="password">Hasło:</label>
            <input type="password" name="password" id="password"
                   placeholder="Wpisz hasło" minlength="8" required>

            <label for="confirm_password">Powtórz hasło:</label>
            <input type="password" name="confirm_password"
                   id="confirm_password" placeholder="Powtórz hasło" required>

            <button type="submit">Zarejestruj się</button>

        </form>

        <p class="login-link">
            Masz już konto? <a href="logowanie.php">Zaloguj się</a>
        </p>

        <p class="home-link">
            <a href="index.php">← Powrót na stronę główną</a>
        </p>

    </div>
</main>

</body>
</html>
