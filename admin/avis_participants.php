<?php
require_once "../includes/auth_admin.php";
require_once "../includes/db.php";

// ✅ Suppression d’un avis (si besoin)
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM feedback WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['flash_success'] = "🗑️ Avis supprimé avec succès.";
    header("Location: avis_participants.php");
    exit;
}

// ✅ Récupération des avis
$stmt = $pdo->query("
    SELECT 
        f.id,
        f.note,
        f.commentaire,
        f.date_feedback,
        u.prenom,
        u.nom,
        fr.titre AS formation_titre
    FROM feedback f
    JOIN users u ON f.utilisateur_id = u.id
    JOIN formations fr ON f.formation_id = fr.id
    ORDER BY f.date_feedback DESC
");
$avis = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Avis des participants - formaHub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f6fa;
            margin: 0;
            padding: 40px;
        }
        .container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 25px;
            max-width: 1000px;
            margin: auto;
        }
        h1 {
            color: #2A4B7C;
            margin-bottom: 20px;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            text-align: left;
            vertical-align: top;
        }
        th {
            background: #2A4B7C;
            color: white;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
        .note {
            font-weight: bold;
            color: #FF6B35;
        }
        .btn-supprimer {
            background: #dc3545;
            color: white;
            padding: 6px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 13px;
        }
        .btn-supprimer:hover {
            background: #c82333;
        }
        .flash-success {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        .no-avis {
            text-align: center;
            color: #555;
            margin-top: 30px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>💬 Avis des participants</h1>

    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="flash-success"><?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?></div>
    <?php endif; ?>

    <?php if (empty($avis)): ?>
        <p class="no-avis">Aucun avis pour le moment.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Participant</th>
                    <th>Formation</th>
                    <th>Note</th>
                    <th>Commentaire</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($avis as $a): ?>
                    <tr>
                        <td><?= htmlspecialchars($a['prenom'] . " " . strtoupper($a['nom'])) ?></td>
                        <td><?= htmlspecialchars($a['formation_titre']) ?></td>
                        <td class="note"><?= htmlspecialchars($a['note']) ?>/5</td>
                        <td><?= nl2br(htmlspecialchars($a['commentaire'])) ?></td>
                        <td><?= date("d/m/Y à H:i", strtotime($a['date_feedback'])) ?></td>
                        <td>
                            <a href="?delete=<?= $a['id'] ?>" class="btn-supprimer" onclick="return confirm('Supprimer cet avis ?')">❌ Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div style="text-align:center; margin-top:20px;">
        <a href="dashboard.php" style="text-decoration:none; color:#2A4B7C;">← Retour au tableau de bord</a>
    </div>
</div>

</body>
</html>
