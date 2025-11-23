<?php
session_start();
require_once "../includes/db.php";
require_once "../includes/auth_formateur.php";

$participant_id = $_GET["participant_id"] ?? null;
$formation_id   = $_GET["formation_id"] ?? null;

if (!$participant_id || !$formation_id) {
    $_SESSION["flash_error"] = "❌ Paramètres manquants.";
    header("Location: mes_formations.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT u.nom, u.prenom, u.email, u.mot_de_passe, u.role, date_creation,
           f.titre AS formation_titre, i.status, i.date_inscription
    FROM inscriptions i
    JOIN users u ON u.id = i.participant_id
    JOIN formations f ON f.id = i.formation_id
    WHERE i.participant_id = ? AND i.formation_id = ?
");

$stmt->execute([$participant_id, $formation_id]);
$data = $stmt->fetch();

if (!$data) {
    $_SESSION["flash_error"] = "❌ Aucune information trouvée.";
    header("Location: mes_formations.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails du participant | FormaHub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            font-family: 'Segoe UI', sans-serif;
        }
        h2 {
            color: #2A4B7C;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #ccc;
            text-align: left;
        }
        th {
            background-color: #f8f8f8;
            width: 250px;
        }
        .btn-back {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 18px;
            background-color: #2A4B7C;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background 0.3s;
        }
        .btn-back:hover {
            background-color: #1f375e;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>👤 Détails du participant</h2>
    
    <table>
        <tr>
            <th>Prénom</th>
            <td><?= htmlspecialchars(ucfirst($data['prenom'])) ?></td>
        </tr>
        <tr>
            <th>Nom</th>
            <td><?= htmlspecialchars(ucfirst($data['nom'])) ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?= htmlspecialchars($data['email']) ?></td>
        </tr>
        <tr>
            <th>Rôle</th>
            <td><?= htmlspecialchars($data['role']) ?></td>
        </tr>
        <tr>
            <th>Formation</th>
            <td><?= htmlspecialchars($data['formation_titre']) ?></td>
        </tr>
        <tr>
            <th>Date d’inscription</th>
            <td><?= date("d/m/Y à H:i", strtotime($data['date_inscription'])) ?></td>
        </tr>
        <tr>
            <th>Statut</th>
            <td><?= ucfirst($data['status']) ?></td>
        </tr>
        <tr>
            <th>Compte créé le</th>
            <td><?= date("d/m/Y", strtotime($data['date_creation'])) ?></td>
        </tr>
    </table>

    <a href="liste_participants.php?formation_id=<?= urlencode($formation_id) ?>" class="btn-back">⬅ Retour à la liste des participants</a>
</div>

</body>
</html>
