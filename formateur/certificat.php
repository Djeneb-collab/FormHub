<?php
require_once "../includes/db.php";
require_once "../includes/fpdf/fpdf.php";
require_once "../includes/qrcode/qrlib.php";

// ✅ Vérification des paramètres
if (empty($_GET["utilisateur_id"]) || empty($_GET["formation_id"])) {
    die("❌ Paramètres manquants.");
}

$utilisateur_id = (int) $_GET["utilisateur_id"];
$formation_id   = (int) $_GET["formation_id"];

// ✅ Récupération des données du participant et de la formation
$stmt = $pdo->prepare("
    SELECT 
        u.nom AS participant_nom, u.prenom AS participant_prenom, u.email,
        f.titre AS formation_titre, f.date_debut, f.date_fin,
        i.token_certificat
    FROM inscriptions i
    JOIN users u ON u.id = i.utilisateur_id
    JOIN formations f ON f.id = i.formation_id
    WHERE i.utilisateur_id = ? 
      AND i.formation_id = ? 
      AND i.status = 'validé'
    LIMIT 1
");
$stmt->execute([$utilisateur_id, $formation_id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    die("❌ Aucune donnée trouvée ou participant non validé pour cette formation.");
}

// ✅ Extraction des données
$participant_nom = ucfirst($data["participant_prenom"]) . " " . strtoupper($data["participant_nom"]);
$formation_titre = $data["formation_titre"];
$date_debut      = $data["date_debut"];
$date_fin        = $data["date_fin"];
$token           = $data["token_certificat"];

// ✅ Dossier temporaire pour QR code
$tempDir = "../temp/";
if (!file_exists($tempDir)) mkdir($tempDir, 0777, true);

// ✅ Génération du QR code
$qrText = "http://localhost/formaHub/verify.php?id={$utilisateur_id}&formation={$formation_id}&token={$token}";
$qrFile = $tempDir . "qr_{$utilisateur_id}_{$formation_id}.png";
QRcode::png($qrText, $qrFile, QR_ECLEVEL_H, 4);

// ✅ Création du certificat PDF
$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetAutoPageBreak(false);

// === FOND CLAIR ===
$pdf->SetFillColor(255, 255, 255);
$pdf->Rect(0, 0, 297, 210, 'F');

// === BANDE BLEUE ===
$pdf->SetFillColor(42, 75, 124);
$pdf->Rect(0, 0, 297, 25, 'F');

// === LOGO ET TITRE ===
$pdf->Image("../assets/images/logo.png", 10, 3, 30);
$pdf->SetFont('Arial', 'B', 22);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetXY(0, 5);
$pdf->Cell(0, 15, utf8_decode("CERTIFICAT DE RÉUSSITE"), 0, 1, 'C');

// === WATERMARK ===
$pdf->Image("../assets/images/logo-transparent.png", 100, 80, 100);

// === CONTENU PRINCIPAL ===
$pdf->SetTextColor(0);
$pdf->SetFont('Arial', '', 14);
$pdf->SetXY(10, 50);
$pdf->MultiCell(277, 10, utf8_decode("Ce certificat est décerné à"), 0, 'C');

// --- NOM COMPLET DU PARTICIPANT ---
$pdf->Ln(4);
$pdf->SetFont('Arial', 'B', 28);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 12, utf8_decode($participant_nom), 0, 1, 'C');
$pdf->Ln(5);

// --- TEXTE SUR LA FORMATION ---
$pdf->SetFont('Arial', '', 14);
$pdf->SetTextColor(0);
$pdf->MultiCell(277, 10, utf8_decode("Pour avoir complété avec succès la formation intitulée :"), 0, 'C');

$pdf->Ln(2);
$pdf->SetFont('Arial', 'I', 16);
$pdf->SetTextColor(255, 107, 53);
$pdf->MultiCell(277, 10, utf8_decode("« " . $formation_titre . " »"), 0, 'C');

$pdf->SetFont('Arial', '', 12);
$pdf->SetTextColor(0);
$pdf->Ln(2);
$pdf->MultiCell(277, 8, utf8_decode("Du " . date("d/m/Y", strtotime($date_debut)) . " au " . date("d/m/Y", strtotime($date_fin))), 0, 'C');

// === SIGNATURE RESPONSABLE ===
$pdf->Image("../assets/images/signature-responsable.png", 30, 150, 40);
$pdf->SetXY(25, 180);
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(50, 5, utf8_decode("Djeneba Cisse"), 0, 2, 'C');
$pdf->SetFont('Arial', 'I', 8);
$pdf->Cell(50, 5, utf8_decode("Responsable de la certification | formaHub"), 0, 2, 'C');

// === TAMPON + QR CODE ===
$pdf->Image("../assets/images/tampon-formahub.png", 130, 150, 35);
$pdf->Image($qrFile, 235, 140, 35);
$pdf->SetFont('Arial', 'I', 8);
$pdf->SetXY(235, 176);
$pdf->Cell(35, 6, utf8_decode("Scannez pour vérifier"), 0, 0, 'C');

// === PIED DE PAGE ===
$pdf->SetDrawColor(200);
$pdf->Line(10, 200, 287, 200);
$pdf->SetFont('Arial', 'I', 8);
$pdf->SetTextColor(100);
$pdf->SetXY(10, 202);
$pdf->Cell(0, 6, utf8_decode("© formaHub | www.formahub.com | Certificat généré automatiquement"), 0, 0, 'C');

// === SAUVEGARDE + AFFICHAGE ===
$outputPath = "../certificats/certificat_{$utilisateur_id}_{$formation_id}.pdf";
$pdf->Output("F", $outputPath);
$pdf->Output("I", "certificat_" . str_replace(' ', '_', $participant_nom) . ".pdf");
