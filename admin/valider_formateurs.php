<?php
require_once "../includes/auth_admin.php";
require_once "../includes/db.php";
require_once "../includes/send_mail.php"; // ✅ ajout pour envoyer les mails

// ✅ Validation / Refus d’un formateur
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $action = $_GET['action'];

    if ($action === 'valider') {
        // 🔹 On valide le formateur
        $stmt = $pdo->prepare("UPDATE users SET est_valide = 1 WHERE id = ? AND role = 'formateur'");
        $stmt->execute([$id]);

        // 🔹 Récupération de ses infos pour l’e-mail
        $stmtInfo = $pdo->prepare("SELECT prenom, nom, email FROM users WHERE id = ?");
        $stmtInfo->execute([$id]);
        $formateur = $stmtInfo->fetch(PDO::FETCH_ASSOC);

        if ($formateur) {
            // 📧 Envoi automatique d’un e-mail de validation
            sendTrainerValidationEmail($formateur['email'], $formateur['prenom'], $formateur['nom']);
        }

        $_SESSION['flash_success'] = "✅ Formateur validé et notification envoyée.";
    } elseif ($action === 'refuser') {
        // ❌ Suppression du formateur
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'formateur'");
        $stmt->execute([$id]);
        $_SESSION['flash_error'] = "❌ Formateur supprimé.";
    }

    header("Location: valider_formateurs.php");
    exit;
}

// ✅ Récupération de tous les formateurs
$stmt = $pdo->query("
    SELECT id, prenom, nom, email, telephone, est_valide
    FROM users
    WHERE role = 'formateur'
    ORDER BY est_valide ASC, nom ASC
");
$formateurs = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Validation des formateurs - formaHub</title>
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
            max-width: 900px;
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
        }
        th {
            background: #2A4B7C;
            color: white;
        }
        .btn {
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            color: white;
            font-size: 13px;
            font-weight: bold;
        }
        .btn-valider { background: #28a745; }
        .btn-refuser { background: #dc3545; }
        .btn-valider:hover { background: #218838; }
        .btn-refuser:hover { background: #c82333; }
        .status {
            font-weight: bold;
            text-transform: capitalize;
        }
        .status.valide { color: #28a745; }
        .status.attente { color: #ff9800; }
        .flash {
            margin-bottom: 20px;
            padding: 10px;
            border-radius: 5px;
            font-weight: bold;
        }
        .flash-success { background: #d4edda; color: #155724; }
        .flash-error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<div class="container">
    <h1>👨‍🏫 Validation des formateurs</h1>

    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="flash flash-success"><?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?></div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="flash flash-error"><?= $_SESSION['flash_error']; unset($_SESSION['flash_error']); ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Nom complet</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($formateurs as $f): ?>
                <tr>
                    <td><?= htmlspecialchars($f['prenom'] . " " . strtoupper($f['nom'])) ?></td>
                    <td><?= htmlspecialchars($f['email']) ?></td>
                    <td><?= htmlspecialchars($f['telephone']) ?></td>
                    <td class="status <?= $f['est_valide'] ? 'valide' : 'attente' ?>">
                        <?= $f['est_valide'] ? 'Validé' : 'En attente' ?>
                    </td>
                    <td>
                        <?php if (!$f['est_valide']): ?>
                            <a href="?action=valider&id=<?= $f['id'] ?>" class="btn btn-valider">✅ Valider</a>
                            <a href="?action=refuser&id=<?= $f['id'] ?>" class="btn btn-refuser" onclick="return confirm('Supprimer ce formateur ?')">❌ Supprimer</a>
                        <?php else: ?>
                            <span style="color: gray;">✔ Déjà validé</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="text-align:center; margin-top:20px;">
        <a href="dashboard.php" style="text-decoration:none; color:#2A4B7C;">← Retour au tableau de bord</a>
    </div>
</div>

</body>
</html>
