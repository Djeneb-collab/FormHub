<?php
session_start();
require_once "includes/db.php";
include "includes/header.php";

// Vérifie panier vide
if (!isset($_SESSION['panier']) || empty($_SESSION['panier'])) {
    header("Location: panier.php");
    exit;
}

// Récupération du total
$total = 0;

if (!empty($_SESSION['panier'])) {
    $ids = implode(",", array_keys($_SESSION['panier']));
    $stmt = $pdo->query("SELECT * FROM formations WHERE id IN ($ids)");
    $formations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($formations as $f) {
        $total += $f['tarif'];
    }
}
?>

<link rel="stylesheet" href="assets/css/paiement.css?v=<?= time() ?>">

<div class="paiement-container">

    <h2 class="titre-paiement">💳 Paiement Mobile Money</h2>
    <p class="sous-titre">Choisissez un opérateur et confirmez votre numéro.</p>

    <form action="paiement_process.php" method="POST" class="paiement-form">

        <div class="operateurs">

            <label class="operateur-card">
                <input type="radio" name="operateur" value="Orange Money" required>
                <img src="assets/images/om.png" alt="Orange Money">
                <span>Orange Money</span>
            </label>

            <label class="operateur-card">
                <input type="radio" name="operateur" value="MTN Mobile Money" required>
                <img src="assets/images/mtn.png" alt="MTN Mobile Money">
                <span>MTN Mobile Money</span>
            </label>

            <label class="operateur-card">
                <input type="radio" name="operateur" value="Moov Money" required>
                <img src="assets/images/moov.png" alt="Moov Money">
                <span>Moov Money</span>
            </label>
        </div>

        <div class="form-group">
            <label for="numero">📱 Numéro Mobile Money</label>
            <input type="text" name="numero" id="numero" placeholder="Ex : 07 77 88 99" required>
        </div>

        <div class="resume-total">
            <p>Total à payer :</p>
            <h3><?= number_format($total, 0, ',', ' ') ?> FCFA</h3>
        </div>

        <button type="submit" class="btn-payer-large">
            ✔️ Valider et payer
        </button>

    </form>

</div>

<?php include "includes/footer.php"; ?>
