<?php
// panier.php
session_start();
require_once 'includes/db.php';
include_once 'includes/header.php';

// Initialise le panier si besoin
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = []; // tableau d'ids de formation => qty (ici qty=1 par formation)
}

// Ajouter une formation au panier via GET ?action=add&id=#
if (isset($_GET['action']) && $_GET['action'] === 'add' && isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    if (!in_array($id, $_SESSION['panier'])) {
        $_SESSION['panier'][] = $id;
        $_SESSION['flash'] = "🛒 Formation ajoutée au panier.";
    } else {
        $_SESSION['flash'] = "ℹ️ Déjà dans le panier.";
    }
    header('Location: panier.php');
    exit;
}

// Supprimer un item ?action=remove&id=#
if (isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $_SESSION['panier'] = array_values(array_filter($_SESSION['panier'], fn($x) => $x !== $id));
    $_SESSION['flash'] = "🗑️ Formation retirée du panier.";
    header('Location: panier.php');
    exit;
}

// Vider le panier ?action=clear
if (isset($_GET['action']) && $_GET['action'] === 'clear') {
    $_SESSION['panier'] = [];
    $_SESSION['flash'] = "🧹 Panier vidé.";
    header('Location: panier.php');
    exit;
}

// Récupérer les détails des formations du panier
$formations = [];
$total = 0;
if (!empty($_SESSION['panier'])) {
    $placeholders = implode(',', array_fill(0, count($_SESSION['panier']), '?'));
    $stmt = $pdo->prepare("SELECT id, titre, tarif, image, date_debut, date_fin FROM formations WHERE id IN ($placeholders)");
    $stmt->execute($_SESSION['panier']);
    $formations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($formations as $f) {
        $total += (int)$f['tarif'];
    }
}
?>

<div class="container" style="padding:30px;">
    <h2>🛒 Mon panier</h2>

    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="message" style="padding:10px;background:#e7f3ff;border-radius:6px;margin-bottom:12px;">
            <?= htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']); ?>
        </div>
    <?php endif; ?>

    <?php if (empty($formations)): ?>
        <p>Votre panier est vide. <a href="formations.php">Voir les formations</a></p>
    <?php else: ?>

        <table style="width:100%;border-collapse:collapse;">
            <thead style="text-align:left;">
                <tr>
                    <th>Formation</th>
                    <th>Dates</th>
                    <th>Tarif</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($formations as $f): ?>
                <tr style="border-bottom:1px solid #eee;">
                    <td style="padding:12px 8px;">
                        <strong><?= htmlspecialchars($f['titre']) ?></strong>
                    </td>
                    <td>
                        <?= date("d/m/Y", strtotime($f['date_debut'])) ?> → <?= date("d/m/Y", strtotime($f['date_fin'])) ?>
                    </td>
                    <td>
                        <?= number_format((int)$f['tarif'],0,',',' ') ?> FCFA
                    </td>
                    <td>
                        <a href="panier.php?action=remove&id=<?= $f['id'] ?>" style="color:#c0392b">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2" style="padding-top:12px;"><strong>Total</strong></td>
                    <td style="padding-top:12px;"><strong><?= number_format($total,0,',',' ') ?> FCFA</strong></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>

        <div style="margin-top:18px; display:flex; gap:12px;">
            <a href="panier.php?action=clear" class="btn btn-secondary" style="background:#ddd;padding:10px 16px;border-radius:6px;">
                Vider le panier
            </a>

            <?php if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'participant'): ?>
                <a href="checkout.php" class="btn btn-primary" style="background:#2A4B7C;color:#fff;padding:10px 16px;border-radius:6px;">
                    Payer maintenant
                </a>
            <?php else: ?>
                <a href="login.php?redirect=/formahub/panier.php" class="btn btn-primary" style="background:#2A4B7C;color:#fff;padding:10px 16px;border-radius:6px;">
                    Connectez-vous pour payer
                </a>
            <?php endif; ?>
        </div>

    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
