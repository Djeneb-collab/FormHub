<?php
require_once "../includes/auth_admin.php";
require_once "../includes/db.php";

// Récupération des données
$total_formations = $pdo->query("SELECT COUNT(*) FROM formations")->fetchColumn();
$total_utilisateurs = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_participants = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'participant'")->fetchColumn();
$total_formateurs = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'formateur'")->fetchColumn();

// Formations par mois (12 derniers mois)
$stmt = $pdo->query("
    SELECT DATE_FORMAT(date_debut, '%Y-%m') as mois, COUNT(*) as total
    FROM formations
    GROUP BY mois
    ORDER BY mois ASC
");
$formations_mois = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Inscriptions par formation
$stmt = $pdo->query("
    SELECT f.titre, COUNT(i.id) as total
    FROM inscriptions i
    JOIN formations f ON i.formation_id = f.id
    GROUP BY f.id
    ORDER BY total DESC
");
$inscriptions_formation = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Statistiques - Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .stats-container {
            max-width: 1100px;
            margin: auto;
            padding: 20px;
        }
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .card {
            background: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        .card h3 {
            margin: 0;
            font-size: 22px;
            color: #2A4B7C;
        }
        .card p {
            font-size: 18px;
            color: #555;
        }
        .charts {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            justify-items: center;
        }
        canvas {
            background: white;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            max-width: 450px;
            height: auto;
        }
        @media (max-width: 768px) {
            .charts {
                grid-template-columns: 1fr;
            }
            canvas {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
<div class="stats-container">
    <h2>📊 Statistiques générales</h2>

    <div class="stats-cards">
        <div class="card">
            <h3>Formations</h3>
            <p><?= $total_formations ?></p>
        </div>
        <div class="card">
            <h3>Utilisateurs</h3>
            <p><?= $total_utilisateurs ?></p>
        </div>
        <div class="card">
            <h3>Participants</h3>
            <p><?= $total_participants ?></p>
        </div>
        <div class="card">
            <h3>Formateurs</h3>
            <p><?= $total_formateurs ?></p>
        </div>
    </div>

    <div class="charts">
        <canvas id="formationsMois"></canvas>
        <canvas id="inscriptionsFormation"></canvas>
    </div>
</div>

<script>
    const formationsMois = document.getElementById('formationsMois').getContext('2d');
    new Chart(formationsMois, {
        type: 'line',
        data: {
            labels: <?= json_encode(array_column($formations_mois, 'mois')) ?>,
            datasets: [{
                label: 'Formations par mois',
                data: <?= json_encode(array_column($formations_mois, 'total')) ?>,
                borderColor: '#FF6B35',
                backgroundColor: 'rgba(255,107,53,0.2)',
                fill: true,
                tension: 0.3
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    const inscriptionsFormation = document.getElementById('inscriptionsFormation').getContext('2d');
    new Chart(inscriptionsFormation, {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($inscriptions_formation, 'titre')) ?>,
            datasets: [{
                label: 'Inscriptions par formation',
                data: <?= json_encode(array_column($inscriptions_formation, 'total')) ?>,
                backgroundColor: '#2A4B7C'
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
</script>
</body>
</html>
