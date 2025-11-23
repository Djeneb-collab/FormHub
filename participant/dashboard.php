<?php
require_once "../includes/auth_participant.php";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord Participant - FormHub</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        .dashboard-container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 30px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        h2 {
            color: #2A4B7C;
        }
        .welcome {
            margin-top: -10px;
            margin-bottom: 30px;
            font-size: 18px;
            color: #444;
        }

        .dashboard-cards {
            margin-top: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .card {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            flex: 1 1 300px;
            text-decoration: none;
            color: inherit;
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }
        .card h3 {
            margin-top: 0;
            color: #2A4B7C;
        }
        .card p {
            color: #555;
            margin-bottom: 15px;
        }

        .btn-orange {
            display: inline-block;
            background-color: #FF6B35;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: background 0.3s;
        }
        .btn-orange:hover {
            background-color: #e25c2d;
        }
        .logout-btn {
            display: inline-block;
            margin-top: 40px;
            text-decoration: none;
            color: #2A4B7C;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    <h2>🎓 Tableau de bord - Participant</h2>
    <p class="welcome">Bienvenue, <?= htmlspecialchars($_SESSION["nom"]) ?> !</p>

    <div class="dashboard-cards">
        <a href="mes_formations.php" class="card">
            <h3>📘 Mes formations</h3>
            <p>Voir les formations auxquelles vous êtes inscrit(e).</p>
        </a>

        <a href="mon_certificat.php" class="card">
            <h3>🎖️ Mon certificat</h3>
            <p>Accédez à votre certificat de réussite (si disponible).</p>
        </a>

        <a href="mes_avis.php" class="card">
            <h3>💬 Mes avis</h3>
            <p>Gérer et consulter mes avis sur les formations suivies.</p>
        </a>
    </div>

    <a class="logout-btn" href="../logout.php">🚪 Se déconnecter</a>
</div>

</body>
</html>
