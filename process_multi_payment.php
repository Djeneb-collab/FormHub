<?php
// process_multi_payment.php
session_start();
require_once 'includes/db.php';
$config = require __DIR__ . '/includes/payment_config.php';

// Sécurité simple
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'participant') {
    header('Location: login.php?redirect=/formahub/checkout.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: checkout.php');
    exit;
}

// Récupérer données
$method = $_POST['method'] ?? '';
$total_xof = intval($_POST['total_xof'] ?? 0);
$total_usd = floatval($_POST['total_usd'] ?? 0);
$billing_name = trim($_POST['billing_name'] ?? '');
$billing_email = trim($_POST['billing_email'] ?? '');
$billing_country = trim($_POST['billing_country'] ?? '');
$billing_address = trim($_POST['billing_address'] ?? '');

// Validation minimale
if ($method === '' || $total_xof <= 0) {
    $_SESSION['flash'] = "Données de paiement invalides.";
    header('Location: checkout.php');
    exit;
}

// Enregistrer une pré-commande (optionnel) / session
$_SESSION['checkout_info'] = [
    'method' => $method,
    'total_xof' => $total_xof,
    'total_usd' => $total_usd,
    'billing_name' => $billing_name,
    'billing_email' => $billing_email,
    'billing_country' => $billing_country,
    'billing_address' => $billing_address,
];

// Rediriger vers le handler correspondant
if ($method === 'stripe') {
    header('Location: payment_stripe.php');
    exit;
} elseif ($method === 'paypal') {
    header('Location: payment_paypal.php');
    exit;
} elseif ($method === 'mobile') {
    header('Location: payment_mobile.php');
    exit;
} else {
    $_SESSION['flash'] = "Méthode de paiement inconnue.";
    header('Location: checkout.php');
    exit;
}
