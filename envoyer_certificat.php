<?php
require 'vendor/autoload.php'; // Charge PHPMailer via Composer
require_once 'includes/fpdf/fpdf.php'; // Charge FPDF

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// === Données fictives à adapter ou à remplacer dynamiquement ===
$nom_prenom = "Djeneba Cisse";
$nom_formation = "Développement Web";
$date_certification = date("d/m/Y");
$email_destinataire = "to@example.com"; // L'adresse Mailtrap de test

// === Génération du PDF ===
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, utf8_decode("Attestation de Réussite"), 0, 1, 'C');
$pdf->Ln(10);
$pdf->SetFont('Arial', '', 12);
$pdf->MultiCell(0, 10, utf8_decode("Nous certifions que $nom_prenom a suivi avec succès la formation \"$nom_formation\" le $date_certification."));
$pdf->Ln(10);
$pdf->Image('assets/images/signature-responsable.png', 150, 90, 40); // Signature

// Enregistre le PDF temporairement
$pdf_path = "attestations/attestation_$nom_prenom.pdf";
$pdf->Output("F", $pdf_path);

// === Envoi avec PHPMailer ===
$mail = new PHPMailer(true);
try {
    // Configuration serveur Mailtrap
    $mail->isSMTP();
    $mail->Host = 'sandbox.smtp.mailtrap.io';
    $mail->SMTPAuth = true;
    $mail->Username = 'b7a6a404fcb41f'; // Remplace avec le vrai
    $mail->Password = '262e1de4a76f8f'; // Remplace avec le vrai
    $mail->Port = 2525;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

    // Expéditeur & destinataire
    $mail->setFrom('noreply@formahub.com', 'formaHub');
    $mail->addAddress($email_destinataire, $nom_prenom);

    // Pièce jointe
    $mail->addAttachment($pdf_path);

    // Contenu
    $mail->isHTML(true);
    $mail->Subject = "Votre attestation de formation FormHub";
    $mail->Body = "Bonjour $nom_prenom,<br><br>Veuillez trouver ci-joint votre attestation de réussite pour la formation \"$nom_formation\".<br><br>Bien cordialement,<br>L'équipe formaHub.";

    $mail->send();
    echo "✅ Email envoyé avec succès à $email_destinataire avec le PDF en pièce jointe.";
} catch (Exception $e) {
    echo "❌ Le message n'a pas pu être envoyé. Erreur : {$mail->ErrorInfo}";
}
?>
