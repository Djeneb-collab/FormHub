<?php
require_once "../includes/auth_participant.php";
require_once "../includes/db.php";

$utilisateur_id = $_SESSION["user_id"];

// Cherche la formation validée avec certificat
$stmt = $pdo->prepare("
    SELECT i.formation_id, i.token_certificat, f.titre
    FROM inscriptions i
    JOIN formations f ON f.id = i.formation_id
    WHERE i.utilisateur_id = ? AND i.status = 'validé' AND i.token_certificat IS NOT NULL
    ORDER BY i.id DESC
    LIMIT 1
");
$stmt->execute([$utilisateur_id]);
$certificat = $stmt->fetch();

require_once "../includes/header.php";
?>

<div class="container" style="margin-top: 40px;">
    <h2 style="color: var(--primary-color); font-family: 'Montserrat', sans-serif;">🎖️ Mon Certificat</h2>

    <?php if ($certificat): ?>
        <p>Votre certificat pour la formation <strong><?= htmlspecialchars($certificat["titre"]) ?></strong> est disponible.</p>

        <a href="../formateur/certificat.php?utilisateur_id=<?= $utilisateur_id ?>&formation_id=<?= $certificat["formation_id"] ?>" target="_blank" class="btn-orange">
            📄 Voir le certificat
        </a>

        <a href="../verify.php?id=<?= $utilisateur_id ?>&formation=<?= $certificat["formation_id"] ?>&token=<?= $certificat["token_certificat"] ?>" target="_blank" class="btn-secondary" style="margin-left: 10px;">
            🔍 Vérifier le certificat
        </a>
    <?php else: ?>
        <div style="color: #b30000; margin-top: 20px;">
            ❌ Aucun certificat disponible pour le moment.
        </div>
    <?php endif; ?>
</div>

<?php require_once "../includes/footer.php"; ?>
