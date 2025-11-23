<?php
require_once "../includes/auth_formateur.php";
require_once "../includes/db.php";

$formateur_id = $_SESSION["user_id"];

/* ----------------- RÉCUPÉRER LES INSCRIPTIONS EN ATTENTE ----------------- */
$stmt = $pdo->prepare("
    SELECT i.id AS inscription_id, i.date_inscription, i.status,
           u.nom, u.prenom, u.email,
           f.titre, f.tarif
    FROM inscriptions i
    INNER JOIN users u ON u.id = i.utilisateur_id
    INNER JOIN formations f ON f.id = i.formation_id
    WHERE f.formateur_id = ?
    AND i.status = 'en attente'
");
$stmt->execute([$formateur_id]);
$inscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* ----------------- ACTION : VALIDER / REFUSER ----------------- */
if (isset($_GET["action"], $_GET["id"])) {
    $id = intval($_GET["id"]);
    $action = $_GET["action"];

    if ($action === "valider") {
        $update = $pdo->prepare("UPDATE inscriptions SET status = 'validé' WHERE id = ?");
        $update->execute([$id]);
    }
    elseif ($action === "refuser") {
        $update = $pdo->prepare("UPDATE inscriptions SET status = 'refusé' WHERE id = ?");
        $update->execute([$id]);
    }

    header("Location: validations.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscriptions en attente</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background:#f4f6f8; }
        .container { max-width: 1100px; margin:40px auto; background:#fff; padding:30px; border-radius:12px; }
        h2 { color:#2A4B7C; margin-bottom:20px; }
        table { width:100%; border-collapse: collapse; }
        th, td { padding:12px; border-bottom:1px solid #ddd; }
        th { background:#2A4B7C; color:white; text-align:left; }
        .btn-green { padding:6px 12px; background:#27ae60; color:white; border-radius:5px; text-decoration:none; }
        .btn-red { padding:6px 12px; background:#c0392b; color:white; border-radius:5px; text-decoration:none; }
        .empty { padding:25px; background:#f0f0f0; text-align:center; border-radius:6px; color:#666; }
    </style>
</head>
<body>

<div class="container">
    <h2>📝 Inscriptions gratuites à valider</h2>

    <?php if (empty($inscriptions)): ?>
        <p class="empty">Aucune inscription en attente pour le moment.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>Participant</th>
                <th>Email</th>
                <th>Formation</th>
                <th>Tarif</th>
                <th>Date</th>
                <th>Action</th>
            </tr>

            <?php foreach ($inscriptions as $i): ?>
                <tr>
                    <td><?= htmlspecialchars($i["prenom"] . " " . $i["nom"]) ?></td>
                    <td><?= htmlspecialchars($i["email"]) ?></td>
                    <td><?= htmlspecialchars($i["titre"]) ?></td>
                    <td>
                        <?= ($i["tarif"] == 0 ? "Gratuit" : number_format($i["tarif"], 0, ',', ' ') . " FCFA") ?>
                    </td>
                    <td><?= date("d/m/Y", strtotime($i["date_inscription"])) ?></td>

                    <td>
                        <a class="btn-green" href="validations.php?action=valider&id=<?= $i['inscription_id'] ?>">Valider</a>
                        <a class="btn-red" href="validations.php?action=refuser&id=<?= $i['inscription_id'] ?>">Refuser</a>
                    </td>
                </tr>
            <?php endforeach; ?>

        </table>
    <?php endif; ?>

</div>

</body>
</html>
