<?php
session_start();
require_once "../includes/db.php";
require_once "../includes/auth_formateur.php";

$formateur_id = $_SESSION["user_id"];

// ✅ Requête corrigée : remplacement de participant_id par utilisateur_id
$stmt = $pdo->prepare("
    SELECT i.*, u.nom AS participant_nom, u.email, f.titre AS formation_titre
    FROM inscriptions i
    JOIN users u ON u.id = i.utilisateur_id
    JOIN formations f ON f.id = i.formation_id
    WHERE i.status = 'validé' AND f.formateur_id = ?
");
$stmt->execute([$formateur_id]);
$certificats = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>📄 Certificats émis - FormHub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #f9f9f9;
            padding: 30px;
        }
        h2 {
            color: #2A4B7C;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #2A4B7C;
            color: white;
        }
        a.btn {
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            font-size: 13px;
        }
        .btn-view { background-color: #28a745; color: white; }
        .btn-send { background-color: #007bff; color: white; }
        .btn-verify { background-color: #FF6B35; color: white; }
        .flash-success { color: green; margin-top: 10px; }
        .flash-error { color: red; margin-top: 10px; }
    </style>
</head>
<body>

    <h2>📄 Certificats émis</h2>
    <a href="dashboard.php">← Retour</a>

    <?php if (isset($_SESSION["flash_success"])): ?>
        <p class="flash-success"><?= htmlspecialchars($_SESSION["flash_success"]) ?></p>
        <?php unset($_SESSION["flash_success"]); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION["flash_error"])): ?>
        <p class="flash-error"><?= htmlspecialchars($_SESSION["flash_error"]) ?></p>
        <?php unset($_SESSION["flash_error"]); ?>
    <?php endif; ?>

    <?php if (!empty($certificats)): ?>
        <table>
            <thead>
                <tr>
                    <th>Participant</th>
                    <th>Formation</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($certificats as $c): ?>
                <tr>
                    <td><?= htmlspecialchars($c["participant_nom"]) ?></td>
                    <td><?= htmlspecialchars($c["formation_titre"]) ?></td>
                    <td><?= htmlspecialchars($c["email"]) ?></td>
                    <td>
                        <a class="btn btn-view" 
                           href="certificat.php?utilisateur_id=<?= $c["utilisateur_id"] ?>&formation_id=<?= $c["formation_id"] ?>" 
                           target="_blank">Voir</a>

                        <a class="btn btn-send" 
                           href="send_certificate.php?utilisateur_id=<?= $c["utilisateur_id"] ?>&formation_id=<?= $c["formation_id"] ?>">Envoyer</a>

                        <a class="btn btn-verify" 
                           href="../verify.php?id=<?= $c["utilisateur_id"] ?>&formation=<?= $c["formation_id"] ?>&token=<?= $c["token_certificat"] ?>" 
                           target="_blank">Vérifier</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Aucun certificat émis pour le moment.</p>
    <?php endif; ?>

</body>
</html>
