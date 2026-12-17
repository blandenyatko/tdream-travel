
<?php
require_once "check_admin.php";


$totalTours = $pdo->query(
    "SELECT COUNT(*) FROM tours"
)->fetchColumn();

$totalDestinations = $pdo->query(
    "SELECT COUNT(*) FROM destinations"
)->fetchColumn();

$totalReservations = $pdo->query(
    "SELECT COUNT(*) FROM reservations"
)->fetchColumn();

$totalUsers = $pdo->query(
    "SELECT COUNT(*) FROM users"
)->fetchColumn();
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel administratora - TDream Travel</title>
    <link rel="stylesheet" href="admin.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f1f5f9;
            color: #263445;
        }

        header {
            background-color: #1769aa;
            color: white;
            text-align: center;
            padding: 30px 15px;
        }

        header h1 {
            margin: 0;
            font-size: 30px;
        }

        header p {
            margin-bottom: 0;
            font-size: 17px;
        }

        main {
            width: 90%;
            max-width: 1100px;
            margin: 30px auto;
        }

        h2 {
            margin-bottom: 20px;
        }

        .statistics {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background-color: white;
            padding: 25px 15px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .stat-card h3 {
            font-size: 16px;
            color: #526579;
            margin-top: 0;
        }

        .stat-card p {
            font-size: 30px;
            font-weight: bold;
            color: #1769aa;
            margin-bottom: 0;
        }

        .management {
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        nav ul {
            list-style: none;
            padding: 0;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        nav a {
            display: block;
            padding: 18px 12px;
            background-color: #1769aa;
            color: white;
            text-decoration: none;
            text-align: center;
            border-radius: 8px;
            transition: background-color 0.2s;
        }

        nav a:hover {
            background-color: #0e4f85;
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #1769aa;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 800px) {
            .statistics {
                grid-template-columns: repeat(2, 1fr);
            }

            nav ul {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            main {
                width: 94%;
                margin: 20px auto;
            }

            header h1 {
                font-size: 24px;
            }

            .statistics {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .stat-card {
                padding: 18px;
            }

            .management {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

    <header>
        <h1>TDream Travel</h1>
        <p>Panel administratora</p>
    </header>

    <main>

        <h2>Statystyki projektu</h2>

        <div class="statistics">

            <section class="stat-card">
                <h3>Liczba wycieczek</h3>
                <p><?= (int)$totalTours ?></p>
            </section>

            <section class="stat-card">
                <h3>Liczba kierunków</h3>
                <p><?= (int)$totalDestinations ?></p>
            </section>

            <section class="stat-card">
                <h3>Liczba rezerwacji</h3>
                <p><?= (int)$totalReservations ?></p>
            </section>

            <section class="stat-card">
                <h3>Liczba użytkowników</h3>
                <p><?= (int)$totalUsers ?></p>
            </section>

        </div>

        <section class="management">

            <h2>Zarządzanie stroną</h2>

            <nav>
                <ul>
                    <li>
                        <a href="tours.php">
                            Zarządzanie wycieczkami
                        </a>
                    </li>

                    <li>
                        <a href="destinations.php">
                            Zarządzanie kierunkami
                        </a>
                    </li>

                    <li>
                        <a href="reservations.php">
                            Zarządzanie rezerwacjami
                        </a>
                    </li>

                    <li>
                        <a href="users.php">
                            Zarządzanie użytkownikami
                        </a>
                    </li>
                </ul>
            </nav>

        </section>

        <p>
            <a class="back-link" href="../index.php">
                Powrót do strony głównej
            </a>
        </p>

    </main>

</body>
</html>
