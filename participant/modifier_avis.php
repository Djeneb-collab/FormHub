<?php
session_start();
require_once "../includes/db.php";
require_once "../includes/auth_participant.php"; // Vérifie rôle = participant

$participant_id = $_SESSION['user_id'];
$avis_id = $_GET['id'] ?? null;

// Vérifier que l'avis existe et appartient bien au participant
$stmt = $pdo->prepare("
    SELECT fb.id, fb.note, fb.commentaire, f.titre 
    FROM feedback fb
    JOIN formations f ON fb.formation_id = f.id
    WHERE fb.id = ? AND fb.participant_id = ?
");
$stmt->execute([$avis_id, $participant_id]);
$avis = $stmt->fetch();

if (!$avis) {
    die("❌ Avis introuvable ou accès non autorisé.");
}

// Si formulaire soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $note = intval($_POST['note']);
    $commentaire = trim($_POST['commentaire']);

    if ($note < 1 || $note > 5) {
        $error = "Veuillez sélectionner une note valide (1 à 5).";
    } else {
        $update = $pdo->prepare("UPDATE feedback SET note = ?, commentaire = ? WHERE id = ? AND participant_id = ?");
        $update->execute([$note, $commentaire, $avis_id, $participant_id]);

        header("Location: mes_avis.php?success=updated");
        exit;
    }
}
?>

<?php include_once "../includes/header.php"; ?>

<div class="container" style="margin-top: 40px; max-width: 600px;">
    <h2 style="color: var(--primary-color);">✏ Modifier mon avis</h2>
    <p><strong>Formation :</strong> <?= htmlspecialchars($avis['titre']) ?></p>

    <?php if (!empty($error)): ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Note (1 à 5) ⭐</label>
        <select name="note" required>
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <option value="<?= $i ?>" <?= ($avis['note'] == $i) ? 'selected' : '' ?>>
                    <?= $i ?> étoile<?= $i > 1 ? 's' : '' ?>
                </option>
            <?php endfor; ?>
        </select>

        <label style="margin-top: 15px;">Commentaire</label>
        <textarea name="commentaire" required><?= htmlspecialchars($avis['commentaire']) ?></textarea>

        <button type="submit" style="margin-top: 15px; background: var(--accent-color); color: white; border: none; padding: 10px 18px; border-radius: 5px; cursor: pointer;">
            💾 Enregistrer les modifications
        </button>
    </form>
</div>

<?php include_once "../includes/footer.php"; ?>
