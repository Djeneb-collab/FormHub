<?php
session_start();
require_once "../includes/db.php";
require_once "../includes/auth_formateur.php";

$formation_id = $_GET['formation_id'] ?? null;

if (!$formation_id || !is_numeric($formation_id)) {
    $_SESSION['flash_error'] = "❌ Formation invalide.";
    header("Location: mes_formations.php");
    exit;
}

// 🔹 Vérification que la formation appartient bien au formateur connecté
$stmt = $pdo->prepare("SELECT titre FROM formations WHERE id = ? AND formateur_id = ?");
$stmt->execute([$formation_id, $_SESSION['user_id']]);
$formation = $stmt->fetch();

if (!$formation) {
    $_SESSION['flash_error'] = "❌ Formation introuvable ou non autorisée.";
    header("Location: mes_formations.php");
    exit;
}

// 🔹 Récupération des participants inscrits à cette formation
$stmt = $pdo->prepare("
    SELECT i.*, u.nom, u.prenom, u.email
    FROM inscriptions i
    JOIN users u ON u.id = i.utilisateur_id
    WHERE i.formation_id = ?
    ORDER BY u.nom ASC
");
$stmt->execute([$formation_id]);
$participants = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Participants - <?= htmlspecialchars($formation['titre']) ?> | formaHub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #f4f6f9;
            margin: 0;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        h1 {
            color: #2A4B7C;
            font-family: 'Montserrat', sans-serif;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .back-link {
            text-decoration: none;
            color: #2A4B7C;
            font-weight: 600;
            margin-bottom: 20px;
            display: inline-block;
        }

        .back-link:hover {
            color: #FF6B35;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background-color: #2A4B7C;
            color: white;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        .btn {
            padding: 6px 10px;
            font-size: 13px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-weight: 600;
            margin-right: 5px;
            transition: 0.3s;
        }

        .btn-valider { background-color: #28a745; }
        .btn-refuser { background-color: #dc3545; }
        .btn-certificat { background-color: #007bff; }
        .btn-details { background-color: #6c757d; }

        .btn:hover {
            opacity: 0.9;
        }

        .status {
            font-weight: bold;
            text-transform: capitalize;
        }

        .status.validé { color: #28a745; }
        .status.refusé { color: #dc3545; }
        .status["en attente"] { color: #888; }

        .empty {
            color: #777;
            text-align: center;
            margin-top: 30px;
            font-style: italic;
        }
    </style>
</head>
<body>

<div class="container">
    <a class="back-link" href="mes_formations.php">← Retour aux formations</a>
    <h1>👥 Participants — <?= htmlspecialchars($formation['titre']) ?></h1>

    <?php if ($participants): ?>
        <table>
            <thead>
                <tr>
                    <th>Nom complet</th>
                    <th>Email</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($participants as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars(ucfirst($p['prenom']) . " " . strtoupper($p['nom'])) ?></td>
                        <td><?= htmlspecialchars($p['email']) ?></td>
                        <td class="status <?= strtolower($p['status']) ?>">
                            <?= htmlspecialchars($p['status'] ?? 'en attente') ?>
                        </td>
                        <td>
                            <?php if ($p['status'] === 'en attente'): ?>
                                <a href="valider_participant.php?utilisateur_id=<?= $p['utilisateur_id'] ?>&formation_id=<?= $formation_id ?>" class="btn btn-valider">✅ Valider</a>
                                <a href="refuser_participant.php?utilisateur_id=<?= $p['utilisateur_id'] ?>&formation_id=<?= $formation_id ?>" class="btn btn-refuser">❌ Refuser</a>
                            <?php elseif ($p['status'] === 'validé'): ?>
                                <a href="certificat.php?utilisateur_id=<?= $p['utilisateur_id'] ?>&formation_id=<?= $formation_id ?>" class="btn btn-certificat" target="_blank">📄 Certificat</a>
                            <?php endif; ?>
                            <a href="participant_details.php?utilisateur_id=<?= $p['utilisateur_id'] ?>&formation_id=<?= $formation_id ?>" class="btn btn-details">ℹ️ Détails</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="empty">Aucun participant inscrit à cette formation.</p>
    <?php endif; ?>
</div>

</body>
</html>
