<?php
// add_to_cart.php
session_start();
require_once 'includes/db.php';

// méthode: POST (recommandé), accepte aussi GET pour liens rapides
$formation_id = isset($_REQUEST['formation_id']) ? intval($_REQUEST['formation_id']) : 0;
if ($formation_id <= 0) {
    header('Location: formations.php');
    exit;
}

// si pas connecté -> rediriger vers login, avec retour vers la page formation ou vers le panier
if (!isset($_SESSION['user_id'])) {
    // on redirige vers login et on garde en session l'intention d'ajout (pour UX meilleure)
    $_SESSION['after_login_add_to_cart'] = $formation_id;
    header('Location: login.php?redirect=' . urlencode('/formahub/formation_details.php?id=' . $formation_id));
    exit;
}

// vérif exists formation
$stmt = $pdo->prepare("SELECT id, titre, tarif, image FROM formations WHERE id = ?");
$stmt->execute([$formation_id]);
$formation = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$formation) {
    header('Location: formations.php');
    exit;
}

// initialiser panier en session
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// ajouter sans duplication (quantité 1 par formation)
if (!in_array($formation_id, $_SESSION['cart'])) {
    $_SESSION['cart'][] = $formation_id;
}

// redirect vers page panier
header('Location: cart.php');
exit;
