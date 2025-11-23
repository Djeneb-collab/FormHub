<?php
session_start();

/* ----------------- ACCÈS INTERDIT SI PAS DE DONNÉES ----------------- */
if (!isset($_SESSION['paiement_success'])) {
    header("Location: index.php");
    exit;
}

$data = $_SESSION['paiement_success'];
unset($_SESSION['paiement_success']); // On nettoie après usage

include "includes/header.php";
?>

<style>
.paiement-container {
    max-width: 750px;
    margin: 40px auto;
    background: #fff;
    padding: 35px;
    border-radius: 14px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.08);
    text-align: center;
}

.titre-paiement {
    font-size: 30px;
    font-weight: bold;
    color: #2A4B7C;
}

.sous-titre {
    font-size: 18px;
    color: #444;
    margin-top: -5px;
}

.recu-box {
    margin-top: 25px;
    background: #f8faff;
    border-left: 5px solid #2A4B7C;
    padding: 20px 25px;
    border-radius: 10px;
    text-align: left;
}

.recu-box p {
    font-size: 16px;
    margin: 10px 0;
}

.montant {
    color: #FF6B35;
    font-size: 24px;
    font-weight: bold;
}

.btn-primary-formahub {
    display: inline-block;
    padding: 12px 25px;
    background: #FF6B35;
    color: #fff;
    text-decoration: none;
    border-radius: 10px;
    font-size: 16px;
    margin-top: 25px;
    box-shadow: 0 3px 12px rgba(255,107,53,0.30);
    transition: background 0.2s;
}
.btn-primary-formahub:hover {
    background: #e45b2c;
}
</style>


<div class="paiement-container">
    <h2 class="titre-paiement">🎉 Paiement réussi !</h2>
    <p class="sous-titre">Merci pour votre confiance.</p>

    <div class="recu-box">
        <h3 style="color:#2A4B7C;">📄 Détails du paiement</h3>

        <p><strong>Opérateur :</strong> <?= htmlspecialchars($data['operateur']); ?></p>
        <p><strong>Numéro :</strong> <?= htmlspecialchars($data['numero']); ?></p>

        <p><strong>Montant payé :</strong>
            <span class="montant">
                <?= number_format($data['montant'], 0, ',', ' '); ?> FCFA
            </span>
        </p>
    </div>

    <a href="participant/mes_formations.php" class="btn-primary-formahub">
        📚 Accéder à mes formations
    </a>
</div>

<?php include "includes/footer.php"; ?>
