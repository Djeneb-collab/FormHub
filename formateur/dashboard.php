<?php
require_once "../includes/auth_formateur.php";
require_once "../includes/db.php";

$formateur_id = $_SESSION["user_id"];

// Statistiques
// Nombre de formations
$stmt = $pdo->prepare("SELECT COUNT(*) FROM formations WHERE formateur_id = ?");
$stmt->execute([$formateur_id]);
$total_formations = $stmt->fetchColumn();

// Nombre total de participants inscrits à ses formations
$stmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM inscriptions 
    WHERE formation_id IN (SELECT id FROM formations WHERE formateur_id = ?)
");
$stmt->execute([$formateur_id]);
$total_participants = $stmt->fetchColumn();

// Participants validés
$stmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM inscriptions 
    WHERE formation_id IN (SELECT id FROM formations WHERE formateur_id = ?) 
    AND status = 'validé'
");
$stmt->execute([$formateur_id]);
$participants_valides = $stmt->fetchColumn();

// Certificats émis
$stmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM inscriptions 
    WHERE formation_id IN (SELECT id FROM formations WHERE formateur_id = ?) 
    AND token_certificat IS NOT NULL
");
$stmt->execute([$formateur_id]);
$certificats_emis = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord Formateur - FormHub</title>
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

        /* Statistiques */
        .stats {
            display: flex;
            gap: 20px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }
        .stat-card {
            flex: 1 1 200px;
            background: #2A4B7C;
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        .stat-card h3 {
            margin: 0;
            font-size: 22px;
        }
        .stat-card p {
            font-size: 32px;
            font-weight: bold;
            margin: 10px 0 0;
        }

        /* Cartes d'action */
        .dashboard-cards {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .card {
            background: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            flex: 1 1 300px;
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
    <h2>🎓 Tableau de bord - Formateur</h2>
    <p class="welcome">Bienvenue, <?= htmlspecialchars($_SESSION["nom"]) ?> !</p>

    <!-- Statistiques -->
    <div class="stats">
        <div class="stat-card">
            <h3>📚 Formations</h3>
            <p><?= $total_formations ?></p>
        </div>
        <div class="stat-card">
            <h3>👥 Participants</h3>
            <p><?= $total_participants ?></p>
        </div>
        <div class="stat-card">
            <h3>✅ Validés</h3>
            <p><?= $participants_valides ?></p>
        </div>
        <div class="stat-card">
            <h3>🏆 Certificats</h3>
            <p><?= $certificats_emis ?></p>
        </div>
    </div>

    <!-- Actions -->
    <div class="dashboard-cards">
        <div class="card">
    <h3>📝 Inscriptions à valider</h3>
    <p>Gérez les inscriptions gratuites en attente de validation.</p>
    <a href="validations.php" class="btn-orange">🗂️ Voir</a>
</div>

        <div class="card">
            <h3>📚 Mes formations</h3>
            <p>Consultez et gérez vos formations actuelles.</p>
            <a href="mes_formations.php" class="btn-orange">🔍 Voir</a>
        </div>

        <div class="card">
            <h3>🏆 Certificats émis</h3>
            <p>Consultez les certificats que vous avez générés.</p>
            <a href="certificats_emis.php" class="btn-orange">📄 Voir</a>
        </div>
    </div>

    <a class="logout-btn" href="../logout.php">🚪 Se déconnecter</a>
</div>

</body>
</html>
