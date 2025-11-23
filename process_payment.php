<?php
// process_payment.php — VERSION mPDF (UTF-8, pro, stable)

session_start();
require_once 'includes/db.php';
require_once 'includes/send_mail.php'; // PHPMailer
require_once __DIR__ . '/vendor/autoload.php'; // mPDF

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'participant') {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cart.php');
    exit;
}

/* -------------------- Champs -------------------- */
$total_fcfa        = intval($_POST['total_fcfa'] ?? 0);
$payment_method    = trim($_POST['payment_method'] ?? '');
$payment_reference = trim($_POST['payment_reference'] ?? '');

$billing_firstname = trim($_POST['billing_firstname'] ?? '');
$billing_lastname  = trim($_POST['billing_lastname'] ?? '');
$billing_email     = trim($_POST['billing_email'] ?? '');
$billing_phone     = trim($_POST['billing_phone'] ?? '');
$billing_address   = trim($_POST['billing_address'] ?? '');
$billing_city      = trim($_POST['billing_city'] ?? '');
$billing_country   = trim($_POST['billing_country'] ?? '');

/* -------------------- Validation -------------------- */
if ($total_fcfa <= 0) {
    $_SESSION['flash'] = "Montant invalide.";
    header('Location: checkout.php');
    exit;
}

if (
    !$billing_firstname || !$billing_lastname || !$billing_email ||
    !$billing_phone || !$billing_address || !$billing_city || !$billing_country
) {
    $_SESSION['flash'] = "Veuillez remplir correctement les informations de facturation.";
    header('Location: checkout.php');
    exit;
}

if (!$payment_method || !$payment_reference) {
    $_SESSION['flash'] = "Veuillez sélectionner une méthode de paiement.";
    header('Location: checkout.php');
    exit;
}

if (!filter_var($billing_email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['flash'] = "Email invalide.";
    header('Location: checkout.php');
    exit;
}

/* -------------------- Panier -------------------- */
$panier_ids = $_SESSION['panier'] ?? [];
if (empty($panier_ids)) {
    $_SESSION['flash'] = "Panier vide.";
    header('Location: cart.php');
    exit;
}

/* -------------------- Récupération des formations -------------------- */
$placeholders = implode(',', array_fill(0, count($panier_ids), '?'));

$stmt = $pdo->prepare("SELECT id, titre, tarif FROM formations WHERE id IN ($placeholders)");
$stmt->execute($panier_ids);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$items) {
    $_SESSION['flash'] = "Erreur : paniers invalides.";
    header('Location: cart.php');
    exit;
}

$calc_total = array_sum(array_column($items, 'tarif'));

if ($calc_total !== $total_fcfa) {
    $_SESSION['flash'] = "Montant incorrect. Veuillez réessayer.";
    header('Location: checkout.php');
    exit;
}

/* -------------------- Validation paiement académique -------------------- */
$accepted = false;
$txid = 'TX-' . strtoupper(bin2hex(random_bytes(4)));

if ($payment_method === 'sandbox' && strtoupper($payment_reference) === 'SANDBOX') {
    $accepted = true;
    $txid = 'SANDBOX-' . time();
} elseif (in_array($payment_method, ['mobile_money', 'card', 'paypal'])) {
    $accepted = true;
    $referenceClean = preg_replace('/[^A-Za-z0-9]/', '', $payment_reference);
    if ($referenceClean) {
        $txid = strtoupper(substr($referenceClean, 0, 50));
    }
}

if (!$accepted) {
    $_SESSION['flash'] = "Paiement refusé.";
    header('Location: checkout.php');
    exit;
}

/* -------------------- Enregistrement paiement -------------------- */
try {
    $pdo->beginTransaction();

    $stmtIns = $pdo->prepare("
        INSERT INTO paiements (utilisateur_id, montant, operateur, numero_client, transaction_code, status)
        VALUES (?, ?, ?, ?, ?, 'confirme')
    ");

    $stmtIns->execute([
        $_SESSION['user_id'],
        $calc_total,
        $payment_method,
        $billing_phone,
        $txid
    ]);

    $paiement_id = $pdo->lastInsertId();

    /* Inscriptions */
    $checkIns = $pdo->prepare("SELECT id FROM inscriptions WHERE utilisateur_id = ? AND formation_id = ?");
    $insertIns = $pdo->prepare("
        INSERT INTO inscriptions (utilisateur_id, formation_id, date_inscription, status)
        VALUES (?, ?, NOW(), 'payee')
    ");

    foreach ($items as $it) {
        $checkIns->execute([$_SESSION['user_id'], $it['id']]);
        if ($checkIns->rowCount() === 0) {
            $insertIns->execute([$_SESSION['user_id'], $it['id']]);
        }
    }

    $pdo->commit();

} catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION['flash'] = "Erreur paiement : " . $e->getMessage();
    header('Location: checkout.php');
    exit;
}

/* -------------------- Génération du PDF (mPDF) -------------------- */

$mpdf = new \Mpdf\Mpdf([
    'default_font' => 'dejavusans'
]);

$html = "
<h2 style='text-align:center;'>Reçu de paiement – FormHub</h2>
<p><strong>Référence :</strong> PAY-" . str_pad($paiement_id, 6, '0', STR_PAD_LEFT) . "</p>
<p><strong>Date :</strong> " . date('d/m/Y H:i:s') . "</p>
<p><strong>Nom :</strong> {$billing_firstname} {$billing_lastname}</p>
<p><strong>Email :</strong> {$billing_email}</p>
<p><strong>Pays :</strong> {$billing_country}</p>
<p><strong>Méthode :</strong> {$payment_method} (ref: {$txid})</p>
<br>
<h3>Détails des formations :</h3>
<ul>";

foreach ($items as $it) {
    $html .= "<li>{$it['titre']} — " . number_format($it['tarif'], 0, ',', ' ') . " FCFA</li>";
}

$html .= "</ul>
<h3>Total : " . number_format($calc_total, 0, ',', ' ') . " FCFA</h3>";

$receiptsDir = __DIR__ . '/assets/receipts/';
if (!is_dir($receiptsDir)) mkdir($receiptsDir, 0755, true);

$pdfFilename = 'recu_paiement_' . $paiement_id . '.pdf';
$filepath = $receiptsDir . $pdfFilename;

$mpdf->WriteHTML($html);
$mpdf->Output($filepath, 'F');

/* -------------------- Email -------------------- */
try {
    $stmtU = $pdo->prepare("SELECT nom, prenom, email FROM users WHERE id = ?");
    $stmtU->execute([$_SESSION['user_id']]);
    $user = $stmtU->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        sendReceiptToUser($user, $paiement_id, $calc_total, $filepath);
    }

} catch (Exception $e) {
    error_log("Erreur mail: " . $e->getMessage());
}

/* -------------------- FIN -------------------- */
unset($_SESSION['panier']);

$_SESSION['flash'] = "✅ Paiement confirmé. Un reçu vous a été envoyé.";
header("Location: confirmation.php?id=" . $paiement_id);
exit;
