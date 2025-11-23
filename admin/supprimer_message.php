<?php
// admin/supprimer_message.php
session_start();
require_once '../includes/auth_admin.php';
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' 
    && isset($_POST['id']) 
    && isset($_POST['csrf_token']) 
    && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    
    $id = intval($_POST['id']);

    try {
        $stmt = $pdo->prepare("DELETE FROM contacts WHERE id = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() > 0) {
            $_SESSION['success_message'] = "✅ Le message a été supprimé avec succès.";
        } else {
            $_SESSION['error_message'] = "⚠️ Message introuvable ou déjà supprimé.";
        }
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "❌ Erreur lors de la suppression : " . $e->getMessage();
    }
} else {
    $_SESSION['error_message'] = "❌ Requête invalide.";
}

header("Location: messages.php");
exit;
