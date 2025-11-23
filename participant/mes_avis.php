<?php
session_start();
require_once "../includes/db.php";
require_once "../includes/auth_participant.php"; // Vérifie rôle = participant

$utilisateur_id = $_SESSION['user_id'];

// Suppression d'un avis
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $del = $pdo->prepare("DELETE FROM feedback WHERE id = ? AND utilisateur_id = ?");
    $del->execute([$delete_id, $utilisateur_id]);
    header("Location: mes_avis.php?success=deleted");
    exit;
}

// Récupérer tous les avis du participant
$stmt = $pdo->prepare("
    SELECT fb.id, fb.note, fb.commentaire, fb.date_feedback AS created_at, f.titre 
    FROM feedback fb
    JOIN formations f ON fb.formation_id = f.id
    WHERE fb.utilisateur_id = ?
    ORDER BY fb.date_feedback DESC
");
$stmt->execute([$utilisateur_id]);
$avis = $stmt->fetchAll();
?>
<?php include_once "../includes/header.php"; ?>

<style>
    .avis-container {
        max-width: 1100px;
        margin: 40px auto;
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }
    .avis-container h2 {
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
        background-color: #f4f6f8;
        color: #2A4B7C;
    }
    tr:hover {
        background-color: #f9f9f9;
    }
    .btn-action {
        text-decoration: none;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 14px;
        transition: background 0.3s;
    }
    .btn-edit {
        background-color: #2A4B7C;
        color: #fff;
    }
    .btn-edit:hover {
        background-color: #1f3657;
    }
    .btn-delete {
        background-color: #FF6B35;
        color: #fff;
    }
    .btn-delete:hover {
        background-color: #e25c2d;
    }
    .message-success {
        color: green;
        font-weight: bold;
        margin-bottom: 15px;
    }
</style>

<div class="avis-container">
    <h2>💬 Mes avis</h2>

    <?php if (isset($_GET['success']) && $_GET['success'] === 'deleted'): ?>
        <p class="message-success">✅ Avis supprimé avec succès.</p>
    <?php endif; ?>

    <?php if (empty($avis)): ?>
        <p>Vous n'avez encore laissé aucun avis.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Formation</th>
                    <th>Note</th>
                    <th>Commentaire</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($avis as $a): ?>
                    <tr>
                        <td><?= htmlspecialchars($a['titre']) ?></td>
                        <td>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <?= $i <= $a['note'] ? "⭐" : "☆"; ?>
                            <?php endfor; ?>
                        </td>
                        <td><?= nl2br(htmlspecialchars($a['commentaire'])) ?></td>
                        <td><?= date("d/m/Y", strtotime($a['created_at'])) ?></td>
                        <td>
                            <a href="modifier_avis.php?id=<?= $a['id'] ?>" class="btn-action btn-edit">✏ Modifier</a>
                            <a href="?delete=<?= $a['id'] ?>" class="btn-action btn-delete" onclick="return confirm('Supprimer cet avis ?')">🗑 Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include_once "../includes/footer.php"; ?>
