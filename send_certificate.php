<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
require('includes/fpdf/fpdf.php');

// Étape 1 : Générer le PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Attestation de réussite', 0, 1, 'C');
$pdf->Ln(10);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, 'Ce document certifie que Djeneba Cisse a brillamment réussi la formation formaHub.', 0, 1);

$filename = 'attestation.pdf';
$pdf->Output('F', $filename); // Sauvegarde locale temporaire

// Étape 2 : Envoyer l’email avec le PDF en pièce jointe
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'sandbox.smtp.mailtrap.io';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'b7a6a404fcb41f'; // À remplacer
    $mail->Password   = '262e1de4a76f8f'; // À remplacer
    $mail->Port       = 2525;

    $mail->setFrom('from@formahub.com', 'formaHub');
    $mail->addAddress('to@example.com', 'Djeneba');

    $mail->Subject = 'Votre attestation FormHub';
    $mail->Body    = 'Bonjour Djeneba, veuillez trouver ci-joint votre attestation.';
    $mail->addAttachment($filename);

    $mail->send();
    echo '✅ Email avec attestation envoyé !';
} catch (Exception $e) {
    echo "❌ L'envoi a échoué. Erreur : {$mail->ErrorInfo}";
}
?>
