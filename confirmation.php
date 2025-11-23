<?php
// confirmation.php - Version PRO formaHub (sans paiement_items)
session_start();
require_once 'includes/db.php';
include_once 'includes/header.php';

// Vérification
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='container erreur'>ID de paiement invalide.</div>";
    include_once 'includes/footer.php';
    exit;
}

$paiement_id = intval($_GET['id']);

// Récupérer paiement
$stmt = $pdo->prepare("SELECT * FROM paiements WHERE id = ?");
$stmt->execute([$paiement_id]);
$paiement = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$paiement) {
    echo "<div class='container erreur'>Paiement introuvable.</div>";
    include_once 'includes/footer.php';
    exit;
}

if ($paiement['utilisateur_id'] != $_SESSION['user_id']) {
    echo "<div class='container erreur'>Accès non autorisé.</div>";
    include_once 'includes/footer.php';
    exit;
}

/* ------------------ Récupération des formations ------------------ */
// Version SANS paiement_items → On récupère les formations via inscriptions
$stmtF = $pdo->prepare("
    SELECT f.*
    FROM inscriptions i
    INNER JOIN formations f ON i.formation_id = f.id
    WHERE i.utilisateur_id = ?
      AND i.status IN ('payee','valide','validé')
    ORDER BY i.date_inscription DESC
");
$stmtF->execute([$_SESSION['user_id']]);
$formations = $stmtF->fetchAll(PDO::FETCH_ASSOC);

$pdf_file = "assets/receipts/recu_paiement_" . $paiement_id . ".pdf";
?>

<section class="confirm-box">
    <div class="confirm-icon">🎉</div>

    <h2 class="confirm-title">Paiement confirmé !</h2>
    <p class="confirm-sub">
        Merci pour votre confiance.<br>
        Votre reçu vous a été envoyé par e-mail.
    </p>

    <a href="<?= htmlspecialchars($pdf_file) ?>" target="_blank" class="receipt-link">
        📄 Télécharger mon reçu
    </a>

    <h3 class="confirm-section-title">Formations achetées</h3>

    <ul class="f-list">
        <?php foreach ($formations as $f): ?>
            <li>
                <strong><?= htmlspecialchars($f['titre']) ?></strong>
                <span class="price">
                    <?= number_format($f['tarif'], 0, ',', ' ') ?> FCFA
                </span>
            </li>
        <?php endforeach; ?>
    </ul>

    <p class="confirm-info">
        Vous êtes maintenant inscrit(e) à ces formations.<br>
        Accédez à votre espace participant pour commencer.
    </p>

    <a href="/formahub/participant/dashboard.php" class="btn-primary-formahub">
        Accéder à mon espace
    </a>
</section>

<?php include_once 'includes/footer.php'; ?>
