<?php
session_start();
require_once "../includes/db.php";

// Accès admin
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit;
}

// Récupération des formations
$stmt = $pdo->query("
    SELECT f.id, f.titre, f.description, f.date_debut, f.date_fin, f.tarif, f.duree, 
           f.modalite, f.niveau, f.image,
           u.nom AS formateur_nom, u.prenom AS formateur_prenom
    FROM formations f
    JOIN users u ON f.formateur_id = u.id
    ORDER BY f.date_debut DESC
");
$formations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des formations</title>
    <link rel="stylesheet" href="../assets/css/style.css">

<style>
    body {
        font-family: 'Open Sans', sans-serif;
        background-color: #f4f6f9;
        margin: 0;
        padding: 25px;
    }

    h2 {
        color: #2A4B7C;
        margin-bottom: 10px;
    }

    .top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .btn-orange {
        background-color: #FF6B35;
        color: white;
        padding: 10px 16px;
        border-radius: 5px;
        font-weight: bold;
        text-decoration: none;
        transition: 0.3s;
    }
    .btn-orange:hover { background-color: #e25c2d; }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        border-radius: 8px;
        overflow: hidden;
    }

    thead {
        background-color: #2A4B7C;
        color: white;
    }

    th, td {
        padding: 12px 14px;
        border-bottom: 1px solid #eee;
        font-size: 14px;
        vertical-align: middle;
    }

    tr:hover {
        background-color: #f8f9fb;
    }

    .thumb {
        width: 70px;
        height: 50px;
        object-fit: cover;
        border-radius: 5px;
        border: 1px solid #ddd;
    }

    .status-badge {
        padding: 4px 8px;
        border-radius: 5px;
        font-size: 12px;
        font-weight: bold;
        color: white;
        display: inline-block;
    }

    .future { background: #007bff; }
    .current { background: #28a745; }
    .ended { background: #dc3545; }

    .desc {
        max-width: 240px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .actions a {
        margin-right: 8px;
        text-decoration: none;
        font-weight: bold;
    }

    .actions a.edit { color: #2A4B7C; }
    .actions a.delete { color: #d93025; }

    .back-link {
        display: inline-block;
        margin-bottom: 20px;
        color: #2A4B7C;
        text-decoration: none;
    }
    .back-link:hover { text-decoration: underline; }

    .empty-msg {
        padding: 15px;
        background: #fff3cd;
        color: #856404;
        border-radius: 6px;
        margin-top: 20px;
    }
</style>
</head>
<body>

<h2>📚 Gestion des formations</h2>

<a href="dashboard.php" class="back-link">← Retour au tableau de bord</a>

<div class="top-bar">
    <p>Gérez ici toutes les formations publiées sur FormaHub.</p>
    <a href="ajouter_formation.php" class="btn-orange">➕ Ajouter une formation</a>
</div>

<?php if (count($formations) === 0): ?>
    <div class="empty-msg">Aucune formation trouvée.</div>
<?php else: ?>

<table>
    <thead>
        <tr>
            <th>Image</th>
            <th>Titre</th>
            <th>Formateur</th>
            <th>Dates</th>
            <th>Statut</th>
            <th>Tarif</th>
            <th>Durée</th>
            <th>Modalité</th>
            <th>Niveau</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($formations as $formation): ?>

            <?php
                $now = date("Y-m-d");

                if ($formation["date_fin"] < $now) {
                    $badge = "<span class='status-badge ended'>Terminée</span>";
                } 
                elseif ($formation["date_debut"] > $now) {
                    $badge = "<span class='status-badge future'>À venir</span>";
                }
                else {
                    $badge = "<span class='status-badge current'>En cours</span>";
                }
            ?>

            <tr>
                <td>
                    <img src="../assets/images/formations/<?= htmlspecialchars($formation["image"]) ?>" class="thumb">
                </td>

                <td><?= htmlspecialchars($formation["titre"]) ?></td>

                <td>
                    <?= htmlspecialchars($formation["formateur_prenom"] . " " . $formation["formateur_nom"]) ?>
                </td>

                <td>
                    <?= date("d/m/Y", strtotime($formation["date_debut"])) ?><br>
                    → <?= date("d/m/Y", strtotime($formation["date_fin"])) ?>
                </td>

                <td><?= $badge ?></td>

                <td><?= number_format($formation["tarif"], 0, ',', ' ') ?> FCFA</td>

                <td><?= htmlspecialchars($formation["duree"] ?: "—") ?></td>

                <td><?= htmlspecialchars($formation["modalite"] ?: "—") ?></td>

                <td><?= htmlspecialchars($formation["niveau"] ?: "—") ?></td>

                <td class="desc" title="<?= htmlspecialchars($formation["description"]) ?>">
                    <?= htmlspecialchars($formation["description"]) ?>
                </td>

                <td class="actions">
                    <a class="edit" href="modifier_formation.php?id=<?= $formation["id"] ?>">✏️</a>
                    <a class="delete" href="supprimer_formation.php?id=<?= $formation["id"] ?>" 
                       onclick="return confirm('Confirmer la suppression ?')">🗑</a>
                </td>
            </tr>

        <?php endforeach; ?>
    </tbody>
</table>

<?php endif; ?>

</body>
</html>
