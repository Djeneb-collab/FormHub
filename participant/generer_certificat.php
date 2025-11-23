<?php
require_once "../includes/auth_participant.php";
require_once "../includes/db.php";
require "../vendor/fpdf/fpdf.php"; // adapte le chemin si nécessaire

// Récupère les infos du participant
$participant_id = $_SESSION["id"];
$nom = $_SESSION["nom"];
$date = date("d/m/Y");

// Génère le certificat
$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();

// Logo (si tu as un logo dans assets/images/logo.png)
$pdf->Image('../assets/images/logo.png', 10, 10, 30);

// Titre
$pdf->SetFont('Arial', 'B', 24);
$pdf->Cell(0, 30, utf8_decode('Certificat de participation'), 0, 1, 'C');

$pdf->Ln(10);

// Corps
$pdf->SetFont('Arial', '', 16);
$pdf->Cell(0, 10, utf8_decode("Ce certificat est décerné à :"), 0, 1, 'C');

$pdf->SetFont('Arial', 'B', 20);
$pdf->Cell(0, 15, utf8_decode($nom), 0, 1, 'C');

$pdf->SetFont('Arial', '', 14);
$pdf->Ln(5);
$pdf->Cell(0, 10, utf8_decode("Pour sa participation à la formation FormHub."), 0, 1, 'C');
$pdf->Ln(10);

$pdf->SetFont('Arial', 'I', 12);
$pdf->Cell(0, 10, utf8_decode("Date de délivrance : ") . $date, 0, 1, 'C');

// Signature (ex. image)
$pdf->Image('../assets/images/signature.png', 230, 160, 40); // facultatif

// Enregistre le PDF
$chemin = "../certificats/certificat_" . $participant_id . ".pdf";
$pdf->Output('F', $chemin);

// Redirection vers la page de visualisation
header("Location: mon_certificat.php");
exit;
