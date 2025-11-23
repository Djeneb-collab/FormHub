<?php
// admin/supprimer_tous_messages.php
session_start();
require_once '../includes/auth_admin.php';
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' 
    && isset($_POST['csrf_token']) 
    && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    
    try {
        $pdo->exec("DELETE FROM contacts"); // Supprime tous les messages
        $_SESSION['success_message'] = "✅ Tous les messages ont été supprimés.";
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "❌ Erreur lors de la suppression des messages : " . $e->getMessage();
    }
} else {
    $_SESSION['error_message'] = "❌ Requête invalide.";
}

header("Location: messages.php");
exit;
