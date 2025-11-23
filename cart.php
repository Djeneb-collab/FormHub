<?php
session_start();
require_once 'includes/db.php';
include_once 'includes/header.php';

// Panier : tableau d'IDs
$panier_ids = $_SESSION['panier'] ?? [];

// ACTIONS POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Supprimer un élément
    if (isset($_POST['remove']) && is_numeric($_POST['remove'])) {
        $idRemove = intval($_POST['remove']);
        if (($k = array_search($idRemove, $panier_ids, true)) !== false) {
            unset($panier_ids[$k]);
            $_SESSION['panier'] = array_values($panier_ids);
        }
        header("Location: cart.php");
        exit;
    }

    // Vider panier
    if (isset($_POST['clear'])) {
        unset($_SESSION['panier']);
        header("Location: cart.php");
        exit;
    }
}

// Récupération des détails formations
$formations = [];
$total = 0;

if (!empty($panier_ids)) {
    $placeholders = implode(',', array_fill(0, count($panier_ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM formations WHERE id IN ($placeholders)");
    $stmt->execute($panier_ids);
    $formations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($formations as $f) $total += (int)$f['tarif'];
}
?>

<style>
.cart-container {
    margin-top: 50px;
    margin-bottom: 50px;
}

.cart-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 30px;
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 3px 15px rgba(0,0,0,0.07);
}

.cart-table th {
    background: #2A4B7C;
    color: #fff;
    text-align: left;
    padding: 14px;
    font-size: 15px;
}

.cart-table td {
    padding: 18px 12px;
    border-bottom: 1px solid #eee;
    vertical-align: middle;
}

.cart-img {
    width: 90px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
    margin-right: 12px;
}

.badge-free {
    background: #27ae60;
    color: white;
    padding: 5px 10px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: bold;
}

.badge-paid {
    background: #FF6B35;
    color: white;
    padding: 5px 10px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: bold;
}

.total-box {
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    margin-top: 30px;
    font-size: 20px;
    font-weight: bold;
    color: #2A4B7C;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
}

/* Boutons */
.btn-orange {
    background: #FF6B35;
    color: white !important;
    padding: 12px 22px;
    border-radius: 8px;
    font-weight: bold;
    text-decoration: none;
    border: none;
    transition: 0.2s;
}

.btn-orange:hover {
    background: #e65c2c;
}

.btn-secondary {
    background: #2A4B7C;
    color: white;
    padding: 12px 20px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-weight: bold;
}

.btn-secondary:hover { background: #1e3560; }

.btn-small {
    background: #2A4B7C;
    color: white !important;
    padding: 8px 15px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
    display: inline-block;
}

.btn-small:hover { background: #1f3863; }

.btn-danger {
    background: #c0392b !important;
}

.btn-danger:hover { background: #a83227 !important; }
</style>

<section class="container cart-container">
    <h2 style="color:#2A4B7C;">🧺 Mon panier</h2>

    <?php if (empty($formations)) : ?>

        <p style="font-size:17px;">
            Votre panier est vide.<br><br>
            <a href="formations.php" class="btn-orange">Voir les formations</a>
        </p>

    <?php else: ?>

        <table class="cart-table">
            <thead>
                <tr>
                    <th>Formation</th>
                    <th>Prix</th>
                    <th></th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($formations as $f): ?>
                <tr>
                    <td>
                        <img src="assets/images/formations/<?= htmlspecialchars($f['image']) ?>" class="cart-img">

                        <strong><?= htmlspecialchars($f['titre']) ?></strong><br>

                        <?php if ($f['tarif'] == 0): ?>
                            <span class="badge-free">Gratuit</span>
                        <?php else: ?>
                            <span class="badge-paid">Payant</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?php if ($f['tarif'] == 0): ?>
                            <strong>—</strong>
                        <?php else: ?>
                            <strong><?= number_format($f['tarif'],0,',',' ') ?> FCFA</strong>
                        <?php endif; ?>
                    </td>

                    <td>
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="remove" value="<?= $f['id'] ?>">
                            <button class="btn-small btn-danger">Supprimer</button>
                        </form>

                        <a href="formation_details.php?id=<?= $f['id'] ?>" class="btn-small">
                            Voir
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total-box">
            Total : <?= number_format($total,0,',',' ') ?> FCFA
        </div>

        <div style="margin-top:20px;">
            <form method="post" style="display:inline;">
                <button name="clear" class="btn-secondary">Vider le panier</button>
            </form>

            <a href="<?= isset($_SESSION['user_id']) ? 'checkout.php' : 'login.php?redirect=/formahub/cart.php' ?>" 
               class="btn-orange">
                Passer au paiement 💳
            </a>
        </div>

    <?php endif; ?>

</section>

<?php include_once 'includes/footer.php'; ?>
