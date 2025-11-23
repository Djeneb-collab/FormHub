<?php
// payment_mobile.php
session_start();
require_once 'includes/db.php';
require_once 'includes/payment_config.php';
include_once 'includes/send_mail.php'; // ton helper mail

// Vérif checkout_info
$info = $_SESSION['checkout_info'] ?? null;
$panier_ids = $_SESSION['panier'] ?? [];

if (!$info || empty($panier_ids)) {
    $_SESSION['flash'] = "Session paiement expirée.";
    header('Location: checkout.php');
    exit;
}

// On enregistre le paiement en attente dans la table paiements
try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("INSERT INTO paiements (utilisateur_id, montant, operateur, numero_client, transaction_code, status, date_creation) VALUES (?, ?, ?, ?, ?, 'en_attente', NOW())");
    // Pour MobileMoney on laisse operateur/numero/tx_code vides pour l'instant (l'admin validera)
    $stmt->execute([$_SESSION['user_id'], $info['total_xof'], 'MobileMoney', '', '']);
    $paiement_id = $pdo->lastInsertId();

    // enregister paiement_items si table existante
    $stmtCheck = $pdo->prepare("SHOW TABLES LIKE 'paiement_items'");
    $stmtCheck->execute();
    if ($stmtCheck->rowCount() > 0) {
        $insItem = $pdo->prepare("INSERT INTO paiement_items (paiement_id, formation_id, prix) VALUES (?, ?, ?)");
        foreach ($panier_ids as $fid) {
            // récup prix
            $stmtF = $pdo->prepare("SELECT tarif FROM formations WHERE id = ?");
            $stmtF->execute([$fid]);
            $f = $stmtF->fetch();
            $insItem->execute([$paiement_id, $fid, $f['tarif'] ?? 0]);
        }
    }

    // n'inscrit pas automatiquement, on attend validation manuelle du paiement
    $pdo->commit();

    // notifier utilisateur (mail)
    if (!empty($info['billing_email'])) {
        $body = "Bonjour {$info['billing_name']},<br><br>
            Votre demande de paiement via Mobile Money est enregistrée. Nous vérifierons la transaction et validerons votre inscription dès confirmation.<br><br>
            Réf: PAY-" . str_pad($paiement_id,6,'0',STR_PAD_LEFT);
        @sendMail($info['billing_email'], "Confirmation paiement MobileMoney - formaHub", $body, $info['billing_name']);
    }

    // conserver un flag pour l'écran de confirmation
    $_SESSION['paiement_success'] = [
        'id' => $paiement_id,
        'method' => 'mobile',
        'montant' => $info['total_xof'],
        'devise' => 'XOF'
    ];

    // vider panier côté session (ou garder selon ton souhait)
    unset($_SESSION['panier']);
    header('Location: confirmation.php?id=' . $paiement_id);
    exit;

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    $_SESSION['flash'] = "Erreur lors de l'enregistrement MobileMoney: " . $e->getMessage();
    header('Location: checkout.php');
    exit;
}
