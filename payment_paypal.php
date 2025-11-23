<?php
// payment_paypal.php
session_start();
require_once 'includes/db.php';
$config = require __DIR__ . '/includes/payment_config.php';

// Vérif
$info = $_SESSION['checkout_info'] ?? null;
$panier_ids = $_SESSION['panier'] ?? [];
if (!$info || empty($panier_ids)) {
    $_SESSION['flash'] = "Session expirée.";
    header('Location: checkout.php');
    exit;
}

/*
  Ici normalement tu initialises le SDK PayPal et créé une order en mode sandbox,
  puis tu rediriges l'utilisateur vers PayPal pour payer. Pour la soutenance on
  propose une simulation (mode demo) : on enregistre directement un paiement "simulé".
*/

// Démo / Simulation (mode acad.)
$simulate = true;

if ($simulate) {
    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("INSERT INTO paiements (utilisateur_id, montant, operateur, numero_client, transaction_code, status, date_creation) VALUES (?, ?, ?, ?, ?, 'paye', NOW())");
        // on enregistre en USD converti pour PayPal
        $stmt->execute([$_SESSION['user_id'], $info['total_usd'], 'PayPal', '', 'SIMULATED_TX_' . time()]);
        $paiement_id = $pdo->lastInsertId();

        // inscription automatique
        $inscrire = $pdo->prepare("INSERT INTO inscriptions (utilisateur_id, formation_id, date_inscription, status) VALUES (?, ?, NOW(), 'payee')");
        foreach ($panier_ids as $fid) {
            $check = $pdo->prepare("SELECT id FROM inscriptions WHERE utilisateur_id = ? AND formation_id = ?");
            $check->execute([$_SESSION['user_id'], $fid]);
            if ($check->rowCount() === 0) {
                $inscrire->execute([$_SESSION['user_id'], $fid]);
            }
        }

        $pdo->commit();

        // préparer session de confirmation
        $_SESSION['paiement_success'] = [
            'id' => $paiement_id,
            'method' => 'paypal',
            'montant' => $info['total_usd'],
            'devise' => $config['currency_charge']
        ];
        unset($_SESSION['panier']);
        header('Location: confirmation.php?id=' . $paiement_id);
        exit;
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $_SESSION['flash'] = "Erreur PayPal simulation: " . $e->getMessage();
        header('Location: checkout.php');
        exit;
    }
}

// Si tu veux intégration réelle : implémenter le SDK PayPal ici...
