<?php
session_start();
require_once "../includes/db.php";
include_once "../includes/header.php";

// récupère les formations du panier
$formations = [];

if (isset($_SESSION['panier']) && !empty($_SESSION['panier'])) {
    $ids = implode(',', array_map('intval', $_SESSION['panier']));

    $stmt = $pdo->query("
        SELECT * FROM formations
        WHERE id IN ($ids)
    ");
    $formations = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<div class="panier-container">

    <h2 class="titre-page">🛒 Mon Panier</h2>
    <p class="sous-titre">Voici les formations que vous souhaitez suivre.</p>

    <?php if (empty($formations)) : ?>
        <div class="panier-vide">
            <img src="../assets/images/empty.svg" alt="Panier vide">
            <h3>Votre panier est vide</h3>
            <a href="../formations.php" class="btn-primary">Explorer les formations</a>
        </div>

    <?php else : ?>

        <div class="liste-panier">

            <?php foreach ($formations as $f) : ?>
                <div class="card-panier">
                    <div class="image-box">
                        <img src="../assets/images/formations/<?= $f['image'] ?? 'default.jpg' ?>" alt="">
                    </div>
                    <div class="info-box">
                        <h3><?= htmlspecialchars($f["titre"]) ?></h3>
                        <p class="desc"><?= htmlspecialchars(substr($f["description"], 0, 100)) ?>...</p>
                        <p class="prix"><?= number_format($f['tarif'], 0, ',', ' ') ?> FCFA</p>

                        <a href="remove.php?id=<?= $f['id'] ?>" class="btn-remove">❌ Retirer</a>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>

        <div class="panier-footer">
            <p class="total-label">Total :</p>

            <p class="total-price">
                <?php
                $total = 0;
                foreach ($formations as $f) $total += $f['tarif'];
                echo number_format($total, 0, ',', ' ') . " FCFA";
                ?>
            </p>

            <a href="valider.php" class="btn-valider">
                ✅ Valider mon panier
            </a>
        </div>

    <?php endif; ?>

</div>

<style>
.panier-container {
    max-width: 900px;
    margin: 40px auto;
}

.liste-panier {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.card-panier {
    display: flex;
    gap: 20px;
    background: #fff;
    border-radius: 14px;
    padding: 15px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.08);
}

.card-panier img {
    width: 150px;
    border-radius: 12px;
}

.info-box h3 {
    color: #2A4B7C;
    margin-top: 0;
}

.desc {
    color: #666;
}

.prix {
    font-weight: bold;
    color: #FF6B35;
    margin: 8px 0;
}

.btn-remove {
    background: #ff3b3b;
    padding: 8px 14px;
    color: white;
    border-radius: 6px;
}

.panier-footer {
    margin-top: 25px;
    background: #fff;
    padding: 20px;
    border-radius: 14px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.08);
    text-align: right;
}

.total-label {
    font-size: 18px;
    color: #2A4B7C;
}

.total-price {
    font-size: 26px;
    color: #FF6B35;
    font-weight: bold;
    margin-bottom: 20px;
}

.btn-valider {
    background: #2A4B7C;
    color: white;
    padding: 12px 20px;
    border-radius: 10px;
    font-size: 17px;
}
</style>

<?php include_once "../includes/footer.php"; ?>
