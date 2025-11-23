<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Inclusion automatique via Composer
require 'vendor/autoload.php';

$mail = new PHPMailer(true);

try {
    // 🔧 Activer le mode debug SMTP pour voir les détails
    $mail->SMTPDebug = 2; // Affiche les logs SMTP dans le navigateur
    $mail->Debugoutput = 'html';

    // Configuration SMTP de Mailtrap
    $mail->isSMTP();
    $mail->Host = 'sandbox.smtp.mailtrap.io';
    $mail->SMTPAuth = true;
    $mail->Port = 2525;
    $mail->Username = 'b7a6a404fcb41f'; // ✅ identifiant correct
    $mail->Password = '262e1de4a76f8f'; // ⚠️ remplace ****1e09 par le vrai mot de passe complet

    // Email de test
    $mail->setFrom('from@example.com', 'formaHub');
    $mail->addAddress('to@example.com', 'Djeneba');

    $mail->isHTML(true);
    $mail->Subject = 'Test Mailtrap';
    $mail->Body = '<strong>Ceci est un test de FormHub avec Mailtrap.</strong>';
    $mail->AltBody = 'Ceci est un test en version texte.';

    $mail->send();
    echo '✅ Email envoyé avec succès ! Vérifie sur Mailtrap.';
} catch (Exception $e) {
    echo "❌ Email non envoyé. Erreur : {$mail->ErrorInfo}";
}
