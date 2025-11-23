<?php
// payment_stripe.php
session_start();
require_once 'includes/db.php';
$config = require __DIR__ . '/includes/payment_config.php';

$info = $_SESSION['checkout_info'] ?? null;
$panier_ids = $_SESSION['panier'] ?? [];
if (!$info || empty($panier_ids)) {
    $_SESSION['flash'] = "Session expirée.";
    header('Location: checkout.php');
    exit;
}

// Si tu as installé stripe via composer
// require __DIR__ . '/vendor/autoload.php';
// \Stripe\Stripe::setApiKey($config['stripe']['secret_key']);

// Pour la soutenance on propose une simulation (mode demo) -> paiement immédiat simulé.
// Si tu veux la version réelle, décommente la partie Stripe.

$simulate = true;

if ($simulate) {
    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("INSERT INTO paiements (utilisateur_id, montant, operateur, numero_client, transaction_code, status, date_creation) VALUES (?, ?, ?, ?, ?, 'paye', NOW())");
        // on enregistre montant en USD car Stripe encaînera en USD
        $stmt->execute([$_SESSION['user_id'], $info['total_usd'], 'Stripe', '', 'SIM_STRIPE_' . time()]);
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
        $_SESSION['paiement_success'] = [
            'id' => $paiement_id,
            'method' => 'stripe',
            'montant' => $info['total_usd'],
            'devise' => $config['currency_charge']
        ];
        unset($_SESSION['panier']);
        header('Location: confirmation.php?id=' . $paiement_id);
        exit;
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $_SESSION['flash'] = "Erreur Stripe simulation: " . $e->getMessage();
        header('Location: checkout.php');
        exit;
    }
}

/* --------- Version réelle (à activer si tu as stripe/keys) ----------
try {
    $line_items = [];
    foreach ($panier_ids as $fid) {
        $stmt = $pdo->prepare("SELECT titre, tarif FROM formations WHERE id = ?");
        $stmt->execute([$fid]);
        $f = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($f) {
            // Stripe attend les montants en cents et en USD
            $amount_usd = round(((int)$f['tarif']) / $config['xof_to_usd'], 2);
            $line_items[] = [
                'price_data' => [
                    'currency' => $config['currency_charge'],
                    'product_data' => ['name' => $f['titre']],
                    'unit_amount' => intval($amount_usd * 100)
                ],
                'quantity' => 1
            ];
        }
    }

    $session = \Stripe\Checkout\Session::create([
        'payment_method_types' => ['card'],
        'line_items' => $line_items,
        'mode' => 'payment',
        'success_url' => 'https://yourdomain.com/formahub/payment_success_stripe.php?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url' => 'https://yourdomain.com/formahub/checkout.php',
    ]);

    header("Location: " . $session->url);
    exit;

} catch (\Exception $e) {
    $_SESSION['flash'] = "Erreur Stripe: " . $e->getMessage();
    header('Location: checkout.php');
    exit;
}
*/
