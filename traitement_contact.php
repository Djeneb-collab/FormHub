<?php
// traitement_contact.php
session_start();
require_once 'includes/db.php'; // connexion PDO
require 'vendor/autoload.php'; // PHPMailer via Composer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom     = trim($_POST['nom']);
    $prenom  = trim($_POST['prenom']);
    $email   = trim($_POST['email']);
    $message = trim($_POST['message']);

    if (!empty($nom) && !empty($prenom) && !empty($email) && !empty($message)) {
        try {
            // 🔹 1. Enregistrer en base
            $stmt = $pdo->prepare("INSERT INTO contacts (nom, prenom, email, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nom, $prenom, $email, $message]);

            // 🔹 2. Envoi par mail avec PHPMailer
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = "sandbox.smtp.mailtrap.io"; // Mailtrap (test)
            $mail->SMTPAuth = true;
            $mail->Username = "b7a6a404fcb41f"; 
            $mail->Password = "262e1de4a76f8f"; 
            $mail->Port = 587;

            $mail->setFrom($email, $prenom . " " . $nom);
            $mail->addAddress("ton_email@exemple.com", "FormHub");

            $mail->isHTML(true);
            $mail->Subject = "📩 Nouveau message via FormHub";
            $mail->Body = "
                <h3>Nouveau message de contact</h3>
                <p><strong>Nom :</strong> {$nom}</p>
                <p><strong>Prénom :</strong> {$prenom}</p>
                <p><strong>Email :</strong> {$email}</p>
                <p><strong>Message :</strong><br>{$message}</p>
            ";

            $mail->send();

            $_SESSION['success_message'] = "✅ Votre message a été envoyé avec succès !";
        } catch (Exception $e) {
            $_SESSION['error_message'] = "❌ Erreur lors de l'envoi du message : " . $e->getMessage();
        }
    } else {
        $_SESSION['error_message'] = "⚠️ Tous les champs sont obligatoires.";
    }
}

// Retour sur la page contact
header("Location: contact.php");
exit;
?>
