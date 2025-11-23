<?php
require_once "../includes/auth_formateur.php";
require_once "../includes/db.php";

$formateur_id = $_SESSION["user_id"];

$stmt = $pdo->prepare("SELECT id, titre, description, date_debut, date_fin FROM formations WHERE formateur_id = ?");
$stmt->execute([$formateur_id]);
$formations = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Formations - FormHub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            background: #f5f7fa;
            font-family: 'Segoe UI', sans-serif;
        }
        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h2 {
            color: #2A4B7C;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #2A4B7C;
            color: white;
        }
        .btn-orange {
            background-color: #FF6B35;
            color: white;
            padding: 7px 12px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }
        .btn-orange:hover {
            background-color: #e25c2d;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #2A4B7C;
            font-weight: bold;
        }
        .empty {
            color: #888;
            text-align: center;
            margin-top: 30px;
            font-style: italic;
        }
    </style>
</head>
<body>

<div class="container">
    <a class="back-link" href="dashboard.php">⬅️ Retour au tableau de bord</a>
    <h2>📚 Mes Formations</h2>

    <?php if (count($formations) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Description</th>
                    <th>Dates</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($formations as $f): ?>
                    <tr>
                        <td><?= htmlspecialchars($f["titre"]) ?></td>
                        <td><?= htmlspecialchars($f["description"]) ?></td>
                        <td>
                            Du <?= date("d/m/Y", strtotime($f["date_debut"])) ?>
                            au <?= date("d/m/Y", strtotime($f["date_fin"])) ?>
                        </td>
                        <td>
                            <a class="btn-orange" href="liste_participants.php?formation_id=<?= $f["id"] ?>">👥 Voir les participants</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="empty">Aucune formation trouvée.</p>
    <?php endif; ?>
</div>

</body>
</html>
